<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('buyer_id', $request->user()->id)
            ->with([
                'listing.primaryImage',
                'seller',
                'latestPayment',
            ])
            ->latest()
            ->paginate(10);

        return view('buyer.orders.index', compact('orders'));
    }
}
