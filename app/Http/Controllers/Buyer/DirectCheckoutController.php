<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDirectCheckoutRequest;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;
use Throwable;

class DirectCheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function create(Request $request, int $listing)
    {
        $user = $request->user();

        $product = Listing::with([
            'seller',
            'category',
            'primaryImage',
            'images',
        ])->findOrFail($listing);

        $this->checkProduct($user, $product);

        return view('buyer.checkout.direct', compact(
            'product',
            'user'
        ));
    }

    /**
     * Menyimpan pesanan Direct.
     */
    public function store(
        StoreDirectCheckoutRequest $request,
        int $listing
    ) {
        $validated = $request->validated();

        $order = DB::transaction(function () use (
            $request,
            $validated,
            $listing
        ) {
            // Mengunci data pembeli.
            $user = User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci produk agar tidak diproses
            // bersamaan oleh pembeli lain.
            $product = Listing::whereKey($listing)
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkProduct($user, $product);

            // Mencegah pesanan pembayaran ganda
            // untuk produk yang sama.
            $existingOrder = Order::where('listing_id', $product->id)
                ->where('order_type', 'direct')
                ->whereIn('status', [
                    'awaiting_payment',
                    'paid',
                    'shipped',
                    'delivered',
                    'completed',
                ])
                ->latest('id')
                ->first();

            if ($existingOrder) {
                if ((int) $existingOrder->buyer_id !== (int) $user->id) {
                    abort(
                        409,
                        'Produk sedang dalam proses transaksi dan tidak tersedia.'
                    );
                }

                // Pesanan yang sudah dibayar atau diproses tidak boleh diubah.
                if ($existingOrder->status !== 'awaiting_payment') {
                    abort(
                        409,
                        'Pesanan sebelumnya sudah diproses dan tidak dapat diubah.'
                    );
                }

                // Batalkan percobaan pembayaran sebelumnya jika ada.
                $existingOrder->payments()
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);

                $paymentMethod = $validated['payment_method'];
                $isCod = $paymentMethod === 'cod';

                // Perbarui pesanan lama sesuai metode pembayaran yang dipilih.
                $existingOrder->update([
                    'payment_method' => $paymentMethod,

                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],

                    'delivery_address' => $isCod
                        ? null
                        : $validated['delivery_address'],

                    'meeting_location' => $isCod
                        ? $validated['meeting_location']
                        : null,

                    'meeting_datetime' => $isCod
                        ? $validated['meeting_datetime']
                        : null,

                    'cod_status' => $isCod
                        ? 'pending_seller_approval'
                        : null,

                    'cod_rejection_reason' => null,
                    'cod_approved_at' => null,
                    'cod_buyer_confirmed_at' => null,
                    'cod_seller_confirmed_at' => null,

                    'notes' => $validated['notes'] ?? null,
                ]);

                return $existingOrder->fresh();
            }

            // Harga selalu diambil dari database.
            $itemAmount = (float) $product->price;

            // Biaya layanan sementara 0%.
            $feeRate = 0;

            $feeAmount = round(
                $itemAmount * $feeRate / 100,
                2
            );

            $totalAmount = $itemAmount + $feeAmount;

            $sellerNetAmount = $itemAmount;

            $paymentMethod = $validated['payment_method'];

            // Data khusus COD.
            $isCod = $paymentMethod === 'cod';

            return Order::create([
                'order_code' => 'PNT-' . Str::upper(
                    (string) Str::ulid()
                ),

                'listing_id' => $product->id,
                'buyer_id' => $user->id,
                'seller_id' => $product->seller_id,

                'order_type' => 'direct',

                'item_amount' => $itemAmount,
                'platform_fee_rate' => $feeRate,
                'platform_fee_amount' => $feeAmount,
                'total_amount' => $totalAmount,
                'seller_net_amount' => $sellerNetAmount,

                'payment_method' => $paymentMethod,
                'status' => 'awaiting_payment',

                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],

                // Alamat hanya digunakan untuk pembayaran online.
                'delivery_address' => $isCod
                    ? null
                    : $validated['delivery_address'],

                // Lokasi dan jadwal hanya digunakan untuk COD.
                'meeting_location' => $isCod
                    ? $validated['meeting_location']
                    : null,

                'meeting_datetime' => $isCod
                    ? $validated['meeting_datetime']
                    : null,

                'cod_status' => $isCod
                    ? 'pending_seller_approval'
                    : null,

                'notes' => $validated['notes'] ?? null,
            ]);
        }, 3);

        // Pesan disesuaikan dengan metode pembayaran.
        $successMessage = $order->payment_method === 'cod'
            ? 'Pengajuan COD berhasil dikirim. Menunggu persetujuan penjual.'
            : 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.';


        // ==========================================
        // PEMBAYARAN ONLINE MIDTRANS
        // ==========================================

        if ($order->payment_method === 'transfer') {

            try {

                // Minta Snap Token ke Midtrans.
                $midtrans = app(MidtransService::class);

                $snapData = $midtrans->createSnapTransaction($order);

                // Simpan informasi pembayaran.
                Payment::create([
                    'order_id' => $order->id,
                    'provider' => 'midtrans',

                    'transaction_id' => $snapData['transaction_id'],
                    'snap_token' => $snapData['snap_token'],
                    'redirect_url' => $snapData['redirect_url'],

                    'amount' => $order->total_amount,
                    'status' => 'pending',
                ]);

                // Ambil kembali data produk untuk halaman checkout.
                $product = Listing::with([
                    'seller',
                    'category',
                    'primaryImage',
                    'images',
                ])->findOrFail($order->listing_id);

                // Tampilkan kembali halaman checkout dan buka Snap Popup.
                return view('buyer.checkout.direct', [
                    'product' => $product,
                    'user' => $request->user(),
                    'order' => $order,
                    'snapToken' => $snapData['snap_token'],
                ]);
            } catch (Throwable $e) {

                // Catat error untuk diperiksa di log Laravel.
                Log::error('Gagal membuat transaksi Midtrans', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('orders.index')
                    ->with(
                        'error',
                        'Pesanan berhasil dibuat, tetapi halaman pembayaran gagal dibuka. Silakan coba kembali.'
                    );
            }
        }

        // ==========================================
        // PEMBAYARAN COD
        // ==========================================

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                $order->payment_method === 'cod'
                    ? 'Pengajuan COD berhasil dibuat. Menunggu persetujuan penjual.'
                    : 'Pesanan berhasil dibuat.'
            );
    }

    /**
     * Validasi produk Direct.
     */
    private function checkProduct(
        User $user,
        Listing $product
    ): void {
        abort_unless(
            $user->status === 'active'
                && $user->hasRole('pembeli'),
            403,
            'Akun tidak memiliki akses checkout.'
        );

        abort_if(
            (int) $product->seller_id === (int) $user->id,
            403,
            'Kamu tidak dapat membeli produk sendiri.'
        );

        abort_unless(
            $product->sale_mode === 'direct',
            409,
            'Produk ini bukan produk penjualan langsung.'
        );

        abort_unless(
            $product->status === 'active',
            409,
            'Produk sudah tidak tersedia.'
        );

        abort_unless(
            $product->price !== null
                && (float) $product->price > 0,
            409,
            'Harga produk tidak valid.'
        );
    }
}
