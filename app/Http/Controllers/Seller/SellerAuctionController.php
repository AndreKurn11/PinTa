<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Order;

class SellerAuctionController extends Controller
{
    private function ownedAuctions(Request $request): Builder
    {
        abort_unless($request->user()->status === 'active'
            && $request->user()->hasRole('penjual'), 403);

        return Auction::query()->whereHas('listing', function (Builder $query) use ($request) {
            $query->where('seller_id', $request->user()->id)
                ->where('sale_mode', 'auction');
        });
    }

    private function filterStatus(Builder $query, string $status, $now): Builder
    {
        return match ($status) {
            'running' => $query->where('status', 'running')->where('start_time', '<=', $now)->where('end_time', '>', $now),
            'scheduled' => $query->whereIn('status', ['running', 'scheduled'])->where('end_time', '>', $now)
                ->where(function (Builder $q) use ($now) {
                    $q->where('status', 'scheduled')->orWhere('start_time', '>', $now);
                }),
            'ended' => $query->whereIn('status', ['running', 'scheduled'])->where('end_time', '<=', $now),
            'closed', 'cancelled' => $query->where('status', $status),
            default => $query,
        };
    }

    private function effectiveStatus(Auction $auction, $now): string
    {
        if (in_array($auction->status, ['closed', 'cancelled'], true)) {
            return $auction->status;
        }
        if ($now->gte($auction->end_time)) {
            return 'ended';
        }
        return $auction->status === 'scheduled' || $now->lt($auction->start_time)
            ? 'scheduled' : 'running';
    }

    public function index(Request $request)
    {
        $query = $this->ownedAuctions($request);
        $serverNow = now();
        $labels = ['all' => 'Semua', 'running' => 'Berlangsung', 'scheduled' => 'Terjadwal',
            'ended' => 'Menunggu penutupan', 'closed' => 'Ditutup', 'cancelled' => 'Dibatalkan'];
        $filter = $request->query('status', 'all');
        if (!is_string($filter) || !array_key_exists($filter, $labels)) {
            $filter = 'all';
        }
        $counts = [];
        foreach ($labels as $key => $label) {
            $counts[$key] = $this->filterStatus(clone $query, $key, $serverNow)->count();
        }
        $auctions = $this->filterStatus($query, $filter, $serverNow)
            ->with('listing.primaryImage')->withCount('bids')
            ->orderByDesc('id')->paginate(10)->appends(['status' => $filter]);
        foreach ($auctions as $auction) {
            $auction->effective_status = $this->effectiveStatus($auction, $serverNow);
        }
        return view('seller.auctions.index', compact('auctions', 'labels', 'counts', 'filter', 'serverNow'));
    }

    public function show(Request $request, int $auction)
    {
        $auction = $this->ownedAuctions($request)
            ->with(['listing.primaryImage', 'winner'])->withCount('bids')->findOrFail($auction);
        $serverNow = now();
        $status = $this->effectiveStatus($auction, $serverNow);
        $participants = $auction->bids()->distinct()->count('bidder_id');
        $highest = $auction->bids()->with('bidder')->orderByDesc('amount')
            ->orderBy('bid_time')->orderBy('id')->first();
        $bids = $auction->bids()->with('bidder')->orderByDesc('amount')
            ->orderBy('bid_time')->orderBy('id')->paginate(15);
        $order = Order::where('auction_id', $auction->id)
            ->where('order_type', 'auction')
            ->where('seller_id', $request->user()->id)
            ->first();
        return view('seller.auctions.show', compact(
            'auction',
            'serverNow',
            'status',
            'participants',
            'highest',
            'bids',
            'order'
        ));
    }
}
