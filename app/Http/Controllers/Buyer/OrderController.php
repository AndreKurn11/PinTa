<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    public function index(Request $request)
    {
<<<<<<< HEAD
        $orders = Order::where('buyer_id', $request->user()->id)
            ->with([
                'listing.primaryImage',
                'seller',
                'latestPayment',
            ])
            ->latest()
            ->paginate(10);
=======
        // Mengambil pesanan milik user yang sedang login
        $query = Order::where('buyer_id', $request->user()->id)
            ->with(['listing.primaryImage', 'seller']);

        // Filter satu pesanan jika parameter order diberikan
        if ($request->filled('order')) {

            $validated = $request->validate([
                'order' => ['required', 'integer', 'min:1']
            ]);

            $query->whereKey($validated['order']);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();
>>>>>>> bffcb5e (final revisi dari modul lelang yang sudah disesuaikan 4/4)

        return view('buyer.orders.index', compact('orders'));
    }

    public function confirmCodReceived(Request $request, int $order)
    {
        abort_unless(
            $request->user()->status === 'active'
                && $request->user()->hasRole('pembeli'),
            403,
            'Akun tidak memiliki akses.'
        );

        DB::transaction(function () use ($request, $order) {

            // Ambil pesanan milik pembeli yang sedang login.
            $codOrder = Order::whereKey($order)
                ->where('buyer_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan merupakan pembelian langsung COD.
            abort_unless(
                $codOrder->order_type === 'direct'
                    && $codOrder->payment_method === 'cod',
                422,
                'Pesanan ini bukan transaksi COD.'
            );

            // Pastikan penjual sudah menyetujui COD.
            abort_unless(
                $codOrder->cod_status === 'approved',
                409,
                'Pengajuan COD belum disetujui penjual.'
            );

            // Cegah konfirmasi berulang.
            abort_unless(
                $codOrder->cod_buyer_confirmed_at === null,
                409,
                'Kamu sudah mengonfirmasi penerimaan barang.'
            );

            // Catat konfirmasi pembeli.
            $codOrder->cod_buyer_confirmed_at = now();

            // Barang sudah diterima, tetapi transaksi
            // belum selesai sampai penjual mengonfirmasi uang.
            $codOrder->status = 'delivered';

            $codOrder->save();
        }, 3);

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                'Konfirmasi berhasil. Menunggu penjual mengonfirmasi penerimaan uang tunai.'
            );
    }
}
