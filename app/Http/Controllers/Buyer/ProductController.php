<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class ProductController extends Controller
{
    public function show(int $listing)
    {
        $product = Listing::active()
            ->with([
                'seller',
                'category',
                'images',
                'primaryImage',
                'auction',
            ])
            ->findOrFail($listing);

        $auction = $product->sale_mode === 'auction'
            ? $product->auction
            : null;

        $auctionStatus = 'unavailable';
        $recentBids = collect();
        $bidCount = 0;
        $minimumBid = null;
        $serverNow = now();

        if ($auction) {

            // Mengambil riwayat penawaran tertinggi.
            $recentBids = $auction->bids()
                ->orderByDesc('amount')
                ->orderBy('bid_time')
                ->orderBy('id')
                ->limit(10)
                ->get();

            $bidCount = $auction->bids()->count();

            // Menentukan minimal penawaran berikutnya.
            $minimumBid = $recentBids->isEmpty()
                ? (int) $auction->start_price
                : (int) $recentBids->first()->amount
                    + (int) $auction->min_increment;

            // Memeriksa status dan waktu lelang.
            $auctionStatus = match (true) {
                $auction->status === 'cancelled'
                    => 'cancelled',

                $auction->status === 'closed',
                $serverNow->gte($auction->end_time)
                    => 'closed',

                $serverNow->lt($auction->start_time)
                    => 'scheduled',

                $auction->status === 'running'
                    => 'running',

                default => 'scheduled',
            };
        }

        return view('buyer.products.show', compact(
            'product',
            'auction',
            'auctionStatus',
            'recentBids',
            'bidCount',
            'minimumBid',
            'serverNow'
        ));
    }
}
