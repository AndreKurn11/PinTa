<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\BarterOffer;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BarterHandoverService
{
    /**
     * Memastikan order barter boleh melanjutkan proses serah terima.
     * Uang tambahan pada barter mixed dibayarkan langsung saat pertemuan,
     * bukan melalui Midtrans.
     */
    public function paymentReady(Order $order): bool
    {
        if ($order->order_type !== 'barter') {
            return false;
        }

        if (in_array($order->status, ['paid', 'shipped', 'delivered'], true)) {
            return true;
        }

        return $order->status === 'awaiting_payment'
            && (float) $order->platform_fee_amount <= 0;
    }

    /**
     * Buyer dapat membatalkan penawaran yang masih pending.
     */
    public function cancelPending(int $offerId, int $actor): void
    {
        DB::transaction(function () use ($offerId, $actor) {
            $user = User::whereKey($actor)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $user->status === 'active' && $user->hasRole('pembeli'),
                403
            );

            $offer = BarterOffer::where('offerer_id', $actor)
                ->lockForUpdate()
                ->findOrFail($offerId);

            if ($offer->status === 'cancelled') {
                return;
            }

            abort_unless(
                $offer->status === 'pending',
                409,
                'Hanya penawaran pending yang dapat dibatalkan.'
            );

            $offer->update(['status' => 'cancelled']);

            $this->audit(
                $actor,
                'barter_offers',
                $offer->id,
                ['status' => 'pending'],
                ['status' => 'cancelled']
            );
        }, 3);
    }

    /**
     * Konfirmasi serah terima langsung oleh buyer atau seller.
     * Transaksi selesai setelah kedua pihak mengonfirmasi.
     */
    public function handover(
        int $orderId,
        int $actor,
        string $action,
        ?string $tracking = null
    ): void {
        $initial = Order::where('order_type', 'barter')
            ->where(function ($query) use ($actor) {
                $query->where('buyer_id', $actor)
                    ->orWhere('seller_id', $actor);
            })
            ->findOrFail($orderId);

        $initialOffer = BarterOffer::with('items')
            ->findOrFail($initial->barter_offer_id);

        $ids = $initialOffer->items
            ->pluck('offered_listing_id')
            ->filter()
            ->push($initial->listing_id)
            ->unique()
            ->values();

        DB::transaction(function () use (
            $initial,
            $initialOffer,
            $ids,
            $actor,
            $action
        ) {
            // Urutan penguncian: users -> listings -> offers -> orders -> transactions.
            $user = User::whereKey($actor)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($user->status === 'active', 403);

            $listings = Listing::withTrashed()
                ->whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $offer = BarterOffer::whereKey($initialOffer->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = Order::where('order_type', 'barter')
                ->lockForUpdate()
                ->findOrFail($initial->id);

            $isBuyer = (int) $order->buyer_id === (int) $actor;
            $isSeller = (int) $order->seller_id === (int) $actor;

            abort_unless(
                ($isBuyer && $user->hasRole('pembeli'))
                    || ($isSeller && $user->hasRole('penjual')),
                403
            );

            abort_unless(
                (int) $order->barter_offer_id === (int) $offer->id
                    && $offer->status === 'accepted',
                409,
                'Penawaran barter tidak valid.'
            );

            $transaction = $order->barterTransaction()
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'completed') {
                return;
            }

            abort_unless(
                $this->paymentReady($order),
                409,
                'Order belum memenuhi persyaratan untuk serah terima.'
            );

            abort_if(
                $transaction->inspection_status === 'failed',
                409,
                'Pemeriksaan barang gagal. Hubungi admin.'
            );

            // Barter hanya boleh dilakukan melalui pertemuan langsung.
            $draft = $offer->checkoutDraft;

            abort_unless(
                $draft && $draft->delivery_method === 'cod',
                409,
                'Metode barter harus menggunakan pertemuan langsung.'
            );

            // Tahap ini hanya mendukung barter item dan mixed.
            abort_unless(
                in_array($offer->offer_type, ['item', 'mixed'], true)
                    && $offer->items()->exists(),
                409,
                'Isi penawaran barter tidak valid.'
            );

            // Tidak ada lagi proses send atau tracking pengiriman.
            abort_unless(
                $action === 'receive',
                409,
                'Aksi yang diminta tidak tersedia. Gunakan konfirmasi serah terima.'
            );

            $side = $isBuyer ? 'buyer' : 'seller';
            $field = $side . '_received_at';

            // Mencegah konfirmasi ganda dari pihak yang sama.
            if ($transaction->$field !== null) {
                return;
            }

            // Simpan waktu konfirmasi pihak yang sedang bertindak.
            $transaction->$field = now();
            $transaction->save();

            $this->audit(
                $actor,
                'barter_transactions',
                $transaction->id,
                [$field => null],
                [$field => (string) $transaction->$field]
            );

            // Tunggu sampai buyer dan seller sama-sama mengonfirmasi.
            if (
                $transaction->buyer_received_at === null
                || $transaction->seller_received_at === null
            ) {
                return;
            }

            // Pastikan seluruh listing yang direservasi masih tersedia.
            abort_unless(
                $listings->count() === $ids->count(),
                409,
                'Data barang barter tidak lengkap.'
            );

            foreach ($listings as $listing) {
                abort_unless(
                    !$listing->trashed()
                        && $listing->status === 'in_transaction',
                    409,
                    'Reservasi barang tidak konsisten. Hubungi admin.'
                );

                $expectedOwner = (int) $listing->id === (int) $order->listing_id
                    ? (int) $order->seller_id
                    : (int) $order->buyer_id;

                abort_unless(
                    (int) $listing->seller_id === $expectedOwner,
                    409,
                    'Kepemilikan barang tidak sesuai.'
                );

                $listing->update(['status' => 'sold']);

                $this->audit(
                    $actor,
                    'listings',
                    $listing->id,
                    ['status' => 'in_transaction'],
                    ['status' => 'sold']
                );
            }

            // Selesaikan order setelah kedua pihak mengonfirmasi.
            $oldStatus = $order->status;

            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->audit(
                $actor,
                'orders',
                $order->id,
                ['status' => $oldStatus],
                ['status' => 'completed']
            );
        }, 3);
    }

    /**
     * Mencatat aktivitas ke audit log.
     */
    private function audit(
        int $actor,
        string $table,
        int $id,
        array $old,
        array $new
    ): void {
        AuditLog::create([
            'user_id' => $actor,
            'action' => 'status_change',
            'table_name' => $table,
            'record_id' => $id,
            'old_values' => $old,
            'new_values' => $new,
        ]);
    }
}
