<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil pesanan milik user yang sedang login
        $orders = Order::where('buyer_id', $request->user()->id)
            ->with(['listing.primaryImage', 'seller'])
            ->latest()
            ->paginate(10);

        // Mengirim data pesanan ke halaman Blade
        return view('buyer.orders.index', compact('orders'));
    }
}
