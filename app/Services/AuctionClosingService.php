<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\AuditLog;
use App\Models\Listing;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class AuctionClosingService
{
    public function close(int $auctionId, int $listingId): string
    {
        return DB::transaction(function () use ($auctionId, $listingId) {
            // Urutan sama dengan bagian listing dan auction pada service bidding.
            $listing = Listing::withTrashed()->lockForUpdate()->findOrFail($listingId);
            $auction = Auction::where('listing_id', $listingId)
                ->lockForUpdate()->findOrFail($auctionId);

            // Periksa ulang deadline setelah lock, termasuk perpanjangan anti-sniper.
            if (
                !in_array($auction->status, ['running', 'scheduled'], true)
                || now()->lt($auction->end_time)
            ) {
                return 'skipped';
            }

            if (
                $listing->trashed() || $listing->sale_mode !== 'auction'
                || $listing->status !== 'active'
            ) {
                throw new RuntimeException('Listing tidak aktif atau tidak sesuai. Perlu pemeriksaan manual.');
            }

            if (Order::where('auction_id', $auction->id)->exists()) {
                throw new RuntimeException('Order sudah ada tetapi lelang belum ditutup. Periksa konsistensi data.');
            }

            $winner = $auction->bids()->orderByDesc('amount')
                ->orderBy('bid_time')->orderBy('id')->first();
            $oldAuction = ['status' => $auction->status, 'winner_id' => $auction->winner_id];
            $oldListing = $listing->status;
            $order = null;

            $auction->bids()->update(['is_winning' => false]);
            if ($winner) {
                if ((int) $winner->bidder_id === (int) $listing->seller_id) {
                    throw new RuntimeException('Bid pemenang berasal dari pemilik listing.');
                }
                $winner->is_winning = true;
                $winner->save();
                $auction->winner_id = $winner->bidder_id;
                $auction->winning_bid_id = $winner->id;
                $auction->current_price = $winner->amount;

                // Fee 0% sementara, sesuai kontrak tahap barter.
                $order = Order::create([
                    'order_code' => 'AUC-' . Str::upper(Str::random(20)),
                    'listing_id' => $listing->id,
                    'buyer_id' => $winner->bidder_id,
                    'seller_id' => $listing->seller_id,
                    'order_type' => 'auction',
                    'auction_id' => $auction->id,
                    'barter_offer_id' => null,
                    'item_amount' => $winner->amount,
                    'platform_fee_rate' => 0,
                    'platform_fee_amount' => 0,
                    'total_amount' => $winner->amount,
                    'seller_net_amount' => $winner->amount,
                    'payment_method' => 'transfer',
                    'status' => 'awaiting_payment',
                ]);
                $listing->status = 'in_transaction';
                $this->audit('create', 'orders', $order->id, null, ['auction_id' => $auction->id, 'total_amount' => $order->total_amount, 'status' => $order->status]);
                $this->audit('update', 'bids', $winner->id, ['is_winning' => false], ['is_winning' => true]);
            } else {
                $auction->winner_id = null;
                $auction->winning_bid_id = null;
                $listing->status = 'closed';
            }
            $listing->save();
            $auction->status = 'closed';
            $auction->save();

            $this->audit('status_change', 'listings', $listing->id, ['status' => $oldListing], ['status' => $listing->status]);
            $this->audit('status_change', 'auctions', $auction->id, $oldAuction, [
                'status' => 'closed',
                'winner_id' => $auction->winner_id,
                'winning_bid_id' => $auction->winning_bid_id,
                'order_id' => $order?->id,
            ]);

            return $winner ? 'winner' : 'no_bids';
        }, 3);
    }

    private function audit(string $action, string $table, int $id, ?array $old, array $new): void
    {
        AuditLog::create([
            'user_id' => null,
            'action' => $action,
            'table_name' => $table,
            'record_id' => $id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => null,
            'user_agent' => null,
        ]);
    }
}
