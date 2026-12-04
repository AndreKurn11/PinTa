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
        $query = Order::where('buyer_id', $request->user()->id)
            ->with(['listing.primaryImage', 'seller']);

        // Filter satu pesanan jika parameter order diberikan
        if ($request->filled('order')) {

            $validated = $request->validate([
                'order' => ['required', 'integer', 'min:1']
            ]);

            $query->whereKey($validated['order']);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Mengirim data pesanan ke halaman Blade
        return view('buyer.orders.index', compact('orders'));
    }
}
