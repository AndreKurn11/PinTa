<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\AuditLog;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuctionBidService
{
    private const ANTI_SNIPER_WINDOW_SECONDS = 120;
    private const ANTI_SNIPER_EXTENSION_MINUTES = 5;

    public function place(int $listingId, int $userId, int $amount, ?string $ip, ?string $agent): array
    {
        return DB::transaction(function () use ($listingId, $userId, $amount, $ip, $agent) {
            // Urutan penguncian: pengguna, listing, auction.
            $user = User::query()->lockForUpdate()->findOrFail($userId);
            abort_unless($user->status === 'active' && $user->hasRole('pembeli'), 403);

            $listing = Listing::query()->lockForUpdate()->findOrFail($listingId);
            abort_if((int) $listing->seller_id === $userId, 403, 'Tidak dapat menawar produk sendiri.');
            if ($listing->status !== 'active' || $listing->sale_mode !== 'auction') {
                $this->invalid('Produk tidak tersedia untuk lelang.');
            }

            $auction = Auction::where('listing_id', $listing->id)->lockForUpdate()->firstOrFail();
            // Waktu diperiksa SETELAH lock didapat, bukan saat request tiba.
            $now = now();
            if ($auction->status !== 'running' || $now->lt($auction->start_time) || $now->gte($auction->end_time)) {
                $this->invalid('Lelang tidak sedang berlangsung.');
            }

            $highest = $auction->bids()->orderByDesc('amount')->orderBy('bid_time')->orderBy('id')->first();
            $minimum = $highest
                ? (int) $highest->amount + (int) $auction->min_increment
                : (int) $auction->start_price;

            if ($amount < $minimum || $amount > 9999999999) {
                $this->invalid('Nominal penawaran minimal Rp' . number_format($minimum, 0, ',', '.') . ' dan tidak boleh melebihi batas sistem.');
            }

            $before = ['current_price' => $auction->current_price, 'end_time' => $auction->end_time->toDateTimeString()];
            $bid = $auction->bids()->create([
                'bidder_id' => $user->id,
                'amount' => $amount,
                'bid_time' => $now,
                'is_winning' => false,
            ]);

            // Tambah 5 menit dari deadline lama, hanya untuk bid yang valid.
            $extended = $now->gte($auction->end_time->copy()->subSeconds(self::ANTI_SNIPER_WINDOW_SECONDS));
            $auction->current_price = $amount;
            if ($extended) {
                $auction->end_time = $auction->end_time->copy()->addMinutes(self::ANTI_SNIPER_EXTENSION_MINUTES);
            }
            $auction->save();

            // Pemenang final tidak ditentukan sebelum penutupan lelang.
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'create',
                'table_name' => 'bids',
                'record_id' => $bid->id,
                'new_values' => ['auction_id' => $auction->id, 'amount' => $amount],
                'ip_address' => $ip,
                'user_agent' => $agent === null ? null : mb_substr($agent, 0, 255),
            ]);
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'update',
                'table_name' => 'auctions',
                'record_id' => $auction->id,
                'old_values' => $before,
                'new_values' => ['current_price' => $auction->current_price, 'end_time' => $auction->end_time->toDateTimeString(), 'extended' => $extended],
                'ip_address' => $ip,
                'user_agent' => $agent === null ? null : mb_substr($agent, 0, 255),
            ]);

            return ['bid' => $bid, 'extended' => $extended];
        }, 3);
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['amount' => $message]);
    }
}
