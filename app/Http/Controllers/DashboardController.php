<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Halaman utama marketplace
    public function index(Request $request)
    {
        $query = Listing::active()
            ->with(['category', 'primaryImage', 'auction']);

        // ==========================================
        // SEMBUNYIKAN PRODUK DIRECT YANG SUDAH DIPESAN
        // ==========================================

        $query->whereNotExists(function ($subquery) {
            $subquery->selectRaw('1')
                ->from('orders')
                ->whereColumn('orders.listing_id', 'listings.id')
                ->where('orders.order_type', 'direct')
                ->whereIn('orders.status', [
                    'awaiting_payment',
                    'paid',
                    'shipped',
                    'delivered',
                    'completed',
                ]);
        });

        // ==========================================
        // FILTER LELANG YANG MASIH BERLANGSUNG
        // ==========================================

        $now = now();

        $query->where(function ($q) use ($now) {

            $q->where('sale_mode', '!=', 'auction')

                ->orWhere(function ($q) use ($now) {

                    $q->where('sale_mode', 'auction')

                        ->whereHas('auction', function ($auction) use ($now) {

                            $auction->where('status', 'running')
                                ->where('start_time', '<=', $now)
                                ->where('end_time', '>', $now);
                        });
                });
        });

        // Harga urut harus sama dengan harga yang ditampilkan.
        $displayPrice = "CASE WHEN listings.sale_mode = 'auction' THEN
            (SELECT auctions.current_price FROM auctions
            WHERE auctions.listing_id = listings.id LIMIT 1)
            ELSE listings.price END";

        // ==========================================
        // PENCARIAN PRODUK
        // ==========================================

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }


        // Filter kategori produk
        $allowedCategories = [
            'buku',
            'elektronik',
            'pakaian',
            'sepatu',
            'furnitur-kos',
            'lainnya',
        ];

        $selectedCategories = array_values(array_intersect(
            (array) $request->input('category', []),
            $allowedCategories
        ));

        if (!empty($selectedCategories)) {
            $query->whereHas('category', function ($categoryQuery) use ($selectedCategories) {
                $categoryQuery->whereIn('slug', $selectedCategories);
            });
        }

        // ==========================================
        // FILTER MODE TRANSAKSI
        // ==========================================

        $allowedModes = ['direct', 'barter', 'auction'];

        $saleModes = array_intersect(
            (array) $request->input('sale_mode', []),
            $allowedModes
        );

        if (!empty($saleModes)) {
            $query->whereIn('sale_mode', $saleModes);
        }

        // ==========================================
        // PENGURUTAN PRODUK
        // ==========================================

        switch ($request->input('sort', 'latest')) {
            case 'cheapest':
                $query->orderByRaw("($displayPrice) IS NULL ASC")
                    ->orderByRaw("($displayPrice) ASC");
                break;

            case 'expensive':
                $query->orderByRaw("($displayPrice) IS NULL ASC")
                    ->orderByRaw("($displayPrice) DESC");
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(9)->withQueryString();

        return view('dashboard.index', compact('products'));
    }

    // Dashboard berdasarkan role pengguna
    public function redirectByRole()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('penjual')) {
            return redirect()->route('seller.dashboard');
        }

        if ($user->hasRole('pembeli')) {
            return redirect()->route('dashboard');
        }

        abort(403, 'Anda belum memiliki role yang sesuai.');
    }

    // Dashboard Admin
    public function admin()
    {
        return view('dashboard.admin');
    }

    // Dashboard Pembeli
    public function pembeli()
    {
        return view('dashboard.pembeli');
    }

    // Dashboard Penjual
    public function penjual()
    {
        return view('dashboard.penjual');
    }
}
