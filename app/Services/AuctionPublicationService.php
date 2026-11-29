<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\Listing;

class AuctionPublicationService
{
    // Dipanggil di dalam transaksi publikasi listing yang sudah ada.
    public function create(Listing $listing, array $validated): Auction
    {
        $start = now();

        return $listing->auction()->create([
            'start_price' => $listing->price,
            'current_price' => $listing->price,
            'min_increment' => $validated['min_increment'],
            'start_time' => $start,
            'end_time' => $start->copy()->addDays((int) $validated['auction_duration']),
            'status' => 'running',
        ]);
    }
}
