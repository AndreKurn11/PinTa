<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MyAuctionController extends Controller
{
    private function ownedAuctions(Request $request): Builder
    {
        abort_unless($request->user()->status === 'active'
            && $request->user()->hasRole('pembeli'), 403);

        return Auction::query()->whereHas('bids', function (Builder $query) use ($request) {
            $query->where('bidder_id', $request->user()->id);
        });
    }

    private function filterStatus(Builder $query, string $filter, int $userId, $now): Builder
    {
        return match ($filter) {
            'running' => $query->where('status', 'running')->where('start_time', '<=', $now)->where('end_time', '>', $now),
            'waiting' => $query->whereIn('status', ['scheduled', 'running'])->where('end_time', '<=', $now),
            'scheduled' => $query->whereIn('status', ['scheduled', 'running'])->where('end_time', '>', $now)
                ->where(fn (Builder $q) => $q->where('status', 'scheduled')->orWhere('start_time', '>', $now)),
            'won' => $query->where('status', 'closed')->where('winner_id', $userId),
            'lost' => $query->where('status', 'closed')->whereNotNull('winner_id')->where('winner_id', '!=', $userId),
            'no_winner' => $query->where('status', 'closed')->whereNull('winner_id'),
            'cancelled' => $query->where('status', 'cancelled'),
            default => $query,
        };
    }

    private function result(Auction $auction, int $userId, $now): string
    {
        if ($auction->status === 'cancelled') return 'Dibatalkan';
        if ($auction->status === 'closed') {
            if ($auction->winner_id === null) return 'Tanpa pemenang';
            return (int) $auction->winner_id === $userId ? 'Menang' : 'Kalah';
        }
        if ($now->gte($auction->end_time)) return 'Menunggu penutupan';
        if ($auction->status === 'scheduled' || $now->lt($auction->start_time)) return 'Terjadwal';
        return (int) $auction->leading_bidder_id === $userId ? 'Tawaran tertinggi' : 'Tersalip';
    }

    private function details(Builder $query, int $userId): Builder
    {
        return $query->with(['listing' => fn ($q) => $q->withTrashed()->with(['primaryImage', 'seller'])])
            ->withMax(['bids as my_best_bid' => fn ($q) => $q->where('bidder_id', $userId)], 'amount')
            ->withCount(['bids as my_bid_count' => fn ($q) => $q->where('bidder_id', $userId)])
            ->addSelect(['leading_bidder_id' => \App\Models\Bid::query()->select('bidder_id')
                ->whereColumn('auction_id', 'auctions.id')->orderByDesc('amount')->orderBy('bid_time')->orderBy('id')->limit(1)]);
    }

    public function index(Request $request)
    {
        $query = $this->ownedAuctions($request);
        $userId = (int) $request->user()->id;
        $serverNow = now();
        $labels = ['all' => 'Semua', 'running' => 'Berlangsung', 'waiting' => 'Menunggu hasil', 'scheduled' => 'Terjadwal', 'won' => 'Menang', 'lost' => 'Kalah', 'no_winner' => 'Tanpa pemenang', 'cancelled' => 'Dibatalkan'];
        $filter = $request->query('status', 'all');
        if (!is_string($filter) || !isset($labels[$filter])) $filter = 'all';
        $counts = [];
        foreach ($labels as $key => $label) {
            $counts[$key] = $this->filterStatus(clone $query, $key, $userId, $serverNow)->count();
        }
        $auctions = $this->details($this->filterStatus($query, $filter, $userId, $serverNow), $userId)
            ->orderByDesc('id')->paginate(10)->appends(['status' => $filter]);
        foreach ($auctions as $auction) {
            $auction->result_label = $this->result($auction, $userId, $serverNow);
        }
        return view('buyer.auctions.index', compact('auctions', 'labels', 'filter', 'counts', 'serverNow'));
    }

    public function show(Request $request, int $auction)
    {
        $query = $this->ownedAuctions($request);
        $userId = (int) $request->user()->id;
        $serverNow = now();
        $auction = $this->details($query, $userId)->findOrFail($auction);
        $auction->result_label = $this->result($auction, $userId, $serverNow);
        $bids = $auction->bids()->where('bidder_id', $userId)->orderByDesc('bid_time')->orderByDesc('id')->paginate(15);
        $order = null;
        if ($auction->status === 'closed' && (int) $auction->winner_id === $userId) {
            $order = Order::where('auction_id', $auction->id)->where('order_type', 'auction')
                ->where('buyer_id', $userId)->first();
        }
        return view('buyer.auctions.show', compact('auction', 'bids', 'order', 'serverNow'));
    }


    public function order(Request $request, int $auction)
    {
        $userId = (int) $request->user()->id;

        $auction = $this->ownedAuctions($request)
            ->with(['listing' => fn ($q) => $q->withTrashed()])
            ->where('status', 'closed')
            ->where('winner_id', $userId)
            ->findOrFail($auction);

        $order = Order::where('auction_id', $auction->id)
            ->where('order_type', 'auction')
            ->where('buyer_id', $userId)
            ->firstOrFail();

        return view('buyer.auctions.order', compact(
            'auction',
            'order'
        ));
    }

}
