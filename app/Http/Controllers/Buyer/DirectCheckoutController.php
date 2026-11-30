<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class DirectCheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout produk Direct.
     */
    public function create(Request $request, int $listing)
    {
        $user = $request->user();

        $product = Listing::with([
            'seller',
            'category',
            'primaryImage',
            'images',
        ])->findOrFail($listing);

        $this->checkProduct($user, $product);

        return view('buyer.checkout.direct', compact(
            'product',
            'user'
        ));
    }

    /**
     * Memvalidasi produk sebelum checkout.
     */
    private function checkProduct(
        User $user,
        Listing $product
    ): void {

        // Memastikan akun pembeli aktif.
        abort_unless(
            $user->status === 'active'
                && $user->hasRole('pembeli'),
            403,
            'Akun tidak memiliki akses checkout.'
        );

        // Pembeli tidak boleh membeli produknya sendiri.
        abort_if(
            (int) $product->seller_id === (int) $user->id,
            403,
            'Kamu tidak dapat membeli produk sendiri.'
        );

        // Memastikan produk merupakan penjualan Direct.
        abort_unless(
            $product->sale_mode === 'direct',
            409,
            'Produk ini bukan produk penjualan langsung.'
        );

        // Memastikan produk masih tersedia.
        abort_unless(
            $product->status === 'active',
            409,
            'Produk sudah tidak tersedia.'
        );

        // Memastikan harga valid.
        abort_unless(
            $product->price !== null
                && (float) $product->price > 0,
            409,
            'Harga produk tidak valid.'
        );
    }
}
