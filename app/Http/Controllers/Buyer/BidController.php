<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBidRequest;
use App\Services\AuctionBidService;

class BidController extends Controller
{
    public function store(StoreBidRequest $request, int $listing, AuctionBidService $service)
    {
        $result = $service->place(
            $listing,
            (int) $request->user()->id,
            (int) $request->validated('amount'),
            $request->ip(),
            $request->userAgent()
        );

        return redirect()->route('products.show', $listing)->with(
            'auction_success',
            $result['extended']
                ? 'Penawaran berhasil. Waktu lelang diperpanjang 5 menit.'
                : 'Penawaran berhasil dicatat.'
        );
    }
}
