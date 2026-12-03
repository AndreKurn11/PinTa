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
                if ((int) $existingOrder->buyer_id === (int) $user->id) {
                    return $existingOrder;
                }

                abort(
                    409,
                    'Produk sedang dalam proses transaksi dan tidak tersedia.'
                );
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

                // Metode pembayaran yang dipilih pembeli.
                'payment_method' => $paymentMethod,

                // Status umum pesanan.
                'status' => 'awaiting_payment',

                // Informasi penerima.
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],

                // Alamat hanya untuk transaksi transfer.
                'delivery_address' => $isCod
                    ? null
                    : $validated['delivery_address'],

                'notes' => $validated['notes'] ?? null,

                // Informasi khusus COD.
                'meeting_location' => $isCod
                    ? $validated['meeting_location']
                    : null,

                'meeting_datetime' => $isCod
                    ? $validated['meeting_datetime']
                    : null,

                // Pengajuan COD menunggu persetujuan penjual.
                'cod_status' => $isCod
                    ? 'pending_seller_approval'
                    : null,
            ]);
        }, 3);

        // Pesan disesuaikan dengan metode pembayaran.
        $successMessage = $order->payment_method === 'cod'
            ? 'Pengajuan COD berhasil dikirim. Menunggu persetujuan penjual.'
            : 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.';

        return redirect()
            ->route('orders.index')
            ->with('success', $successMessage);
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
