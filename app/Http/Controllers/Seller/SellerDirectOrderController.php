<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerDirectOrderController extends Controller
{
    /**
     * Daftar pengajuan COD milik penjual.
     */
    public function index(Request $request)
    {
        abort_unless(
            $request->user()->status === 'active'
                && $request->user()->hasRole('penjual'),
            403,
            'Akun tidak memiliki akses.'
        );

        $status = $request->validate([
            'status' => [
                'nullable',
                'in:pending_seller_approval,approved,rejected',
            ],
        ])['status'] ?? null;

        $baseQuery = Order::where('seller_id', $request->user()->id)
            ->where('order_type', 'direct')
            ->where('payment_method', 'cod');

        $counts = (clone $baseQuery)
            ->selectRaw('cod_status, COUNT(*) as total')
            ->groupBy('cod_status')
            ->pluck('total', 'cod_status');

        $orders = (clone $baseQuery)
            ->when($status, function ($query) use ($status) {
                $query->where('cod_status', $status);
            })
            ->with([
                'listing.primaryImage',
                'buyer',
            ])
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('seller.direct-orders.index', compact(
            'orders',
            'counts',
            'status'
        ));
    }

    /**
     * Menyetujui pengajuan COD.
     */
    public function approve(Request $request, int $order)
    {
        abort_unless(
            $request->user()->status === 'active'
                && $request->user()->hasRole('penjual'),
            403,
            'Akun tidak memiliki akses.'
        );

        DB::transaction(function () use ($request, $order) {
            $codOrder = Order::whereKey($order)
                ->where('seller_id', $request->user()->id)
                ->where('order_type', 'direct')
                ->where('payment_method', 'cod')
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $codOrder->cod_status === 'pending_seller_approval',
                409,
                'Pengajuan COD ini sudah pernah diproses.'
            );

            $codOrder->cod_status = 'approved';
            $codOrder->cod_approved_at = now();
            $codOrder->cod_rejection_reason = null;

            $codOrder->save();
        }, 3);

        return redirect()
            ->route('seller.direct-orders.index')
            ->with('success', 'Pengajuan COD berhasil disetujui.');
    }

    /**
     * Menolak pengajuan COD.
     */
    public function reject(Request $request, int $order)
    {
        abort_unless(
            $request->user()->status === 'active'
                && $request->user()->hasRole('penjual'),
            403,
            'Akun tidak memiliki akses.'
        );

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use (
            $request,
            $order,
            $validated
        ) {
            $codOrder = Order::whereKey($order)
                ->where('seller_id', $request->user()->id)
                ->where('order_type', 'direct')
                ->where('payment_method', 'cod')
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $codOrder->cod_status === 'pending_seller_approval',
                409,
                'Pengajuan COD ini sudah pernah diproses.'
            );

            $codOrder->cod_status = 'rejected';
            $codOrder->cod_rejection_reason = $validated['reason'];
            $codOrder->status = 'cancelled';

            $codOrder->save();
        }, 3);

        return redirect()
            ->route('seller.direct-orders.index')
            ->with('success', 'Pengajuan COD berhasil ditolak.');
    }

    public function confirmCodPaymentReceived(Request $request, int $order)
    {
        abort_unless(
            $request->user()->status === 'active'
                && $request->user()->hasRole('penjual'),
            403,
            'Akun tidak memiliki akses.'
        );

        DB::transaction(function () use ($request, $order) {

            $codOrder = Order::whereKey($order)
                ->where('seller_id', $request->user()->id)
                ->where('order_type', 'direct')
                ->where('payment_method', 'cod')
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pengajuan COD sudah disetujui.
            abort_unless(
                $codOrder->cod_status === 'approved',
                409,
                'Pesanan COD ini belum disetujui.'
            );

            // Pembeli harus sudah melakukan konfirmasi terlebih dahulu.
            abort_unless(
                $codOrder->cod_buyer_confirmed_at !== null,
                409,
                'Pembeli belum mengonfirmasi penerimaan barang.'
            );

            // Cegah konfirmasi penjual dilakukan berulang.
            abort_unless(
                $codOrder->cod_seller_confirmed_at === null,
                409,
                'Kamu sudah mengonfirmasi penerimaan uang.'
            );

            $codOrder->cod_seller_confirmed_at = now();

            // Kedua pihak sudah mengonfirmasi.
            $codOrder->status = 'completed';
            $codOrder->completed_at = now();

            $codOrder->save();

            $listing = $codOrder->listing()->lockForUpdate()->first();

            if ($listing) {
                $listing->status = 'sold';
                $listing->save();
            }
        }, 3);

        return redirect()
            ->route('seller.direct-orders.index')
            ->with(
                'success',
                'Konfirmasi penerimaan uang berhasil. Transaksi COD telah selesai.'
            );
    }
}
