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
=======
>>>>>>> 99a0543 (Implementasikan fitur Pembayaran Langsung dan tingkatkan tampilan detail pesanan)
        $query = Order::where('buyer_id', $request->user()->id)
            ->with(['listing.primaryImage', 'seller', 'latestPayment']);

        // Jika diminta, tampilkan pesanan tertentu saja.
        if ($request->filled('order')) {
            $validated = $request->validate([
                'order' => ['required', 'integer', 'min:1'],
            ]);

            $query->whereKey($validated['order']);
        }

<<<<<<< HEAD
        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();
>>>>>>> bffcb5e (final revisi dari modul lelang yang sudah disesuaikan 4/4)
=======
        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('buyer.orders.index', compact('orders'));
    }

    public function show(Request $request, int $order)
    {
        $order = Order::whereKey($order)
            ->where('buyer_id', $request->user()->id)
            ->with([
                'listing.primaryImage',
                'seller',
                'latestPayment',
            ])
            ->firstOrFail();
>>>>>>> 99a0543 (Implementasikan fitur Pembayaran Langsung dan tingkatkan tampilan detail pesanan)

        return view('buyer.orders.show', compact('order'));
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
            $codOrder = Order::whereKey($order)
                ->where('buyer_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $codOrder->order_type === 'direct'
                    && $codOrder->payment_method === 'cod',
                422,
                'Pesanan ini bukan transaksi COD.'
            );

            abort_unless(
                $codOrder->cod_status === 'approved',
                409,
                'Pengajuan COD belum disetujui penjual.'
            );

            abort_unless(
                $codOrder->cod_buyer_confirmed_at === null,
                409,
                'Kamu sudah mengonfirmasi penerimaan barang.'
            );

            $codOrder->cod_buyer_confirmed_at = now();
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
