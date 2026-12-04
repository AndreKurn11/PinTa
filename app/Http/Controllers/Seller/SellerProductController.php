<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use App\Services\AuctionPublicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SellerProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik seller.
     */
    public function index()
    {
        $store = Auth::user()->store;

        if (!$store) {
            abort(404, 'Data toko tidak ditemukan.');
        }

        $listings = Listing::query()
            ->ownedBy(Auth::id())
            ->with([
                'category',
                'images',
                'primaryImage',
                'auction',
            ])
            ->latest()
            ->paginate(10);

        return view('seller.products.index', compact(
            'store',
            'listings'
        ));
    }

    /**
     * Menampilkan form posting produk.
     */
    public function create()
    {
        $store = Auth::user()->store;

        if (!$store) {
            abort(404, 'Data toko tidak ditemukan.');
        }

        $categories = Category::orderBy('name')->get();

        return view('seller.products.create', compact(
            'store',
            'categories'
        ));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        // Validasi input produk
        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'description' => [
                'required',
                'string',
            ],

            'item_condition' => [
                'required',
                'in:like_new,good,fair,needs_repair',
            ],

            'location' => [
                'required',
                'string',
                'max:150',
            ],

            'sale_mode' => [
                'required',
                'in:direct,auction,barter',
            ],

            'price' => [
                'nullable',
                'required_if:sale_mode,direct,auction',
                'numeric',
                'min:0',
            ],

            'images' => [
                'required',
                'array',
                'min:1',
                'max:5',
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'min_increment' => [
                'exclude_unless:sale_mode,auction',
                'required',
                'integer',
                'min:1',
                'max:99999999',
            ],

            'auction_duration' => [
                'exclude_unless:sale_mode,auction',
                'required',
                'in:1,3,7',
            ],

        ]);

        if ($validated['sale_mode'] === 'auction') {
            $request->validate([
                'price' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:99999999',
                ],
            ]);
        }

        // Memastikan seller memiliki toko
        $store = Auth::user()->store;

        if (!$store) {
            abort(404, 'Data toko tidak ditemukan.');
        }

        // Menyiapkan data produk
        $imageFiles = $validated['images'];

        unset($validated['images']);

        $storedPaths = [];

        try {

            DB::transaction(function () use (
                $validated,
                $imageFiles,
                &$storedPaths
            ) {

                // Menyimpan data produk
                $listing = Listing::create([
                    'seller_id' => Auth::id(),
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'item_condition' => $validated['item_condition'],
                    'location' => $validated['location'],
                    'sale_mode' => $validated['sale_mode'],
                    'price' => $validated['sale_mode'] === 'barter'
                        ? null
                        : $validated['price'],
                ]);

                // Menyimpan detail lelang jika mode penjualan auction.
                if ($listing->sale_mode === 'auction') {
                    app(AuctionPublicationService::class)
                        ->create($listing, $validated);
                }

                // Menyimpan seluruh gambar produk
                foreach ($imageFiles as $index => $image) {

                    $path = $image->store('listings', 'public');

                    $storedPaths[] = $path;

                    $listing->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (Throwable $e) {

            // Membersihkan file jika proses database gagal
            Storage::disk('public')->delete($storedPaths);

            throw $e;
        }
        if ($validated['sale_mode'] === 'auction') {

            return redirect()
                ->route('seller.auctions.index')
                ->with('success', 'Produk lelang berhasil diposting!');

        }

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil diposting!');
    }


    /**
     * Menampilkan form edit produk.
     */
    public function edit(Listing $listing)
    {
        // Pastikan produk milik seller yang sedang login.
        abort_unless(
            $listing->seller_id === Auth::id(),
            403,
            'Kamu tidak memiliki akses untuk mengedit produk ini.'
        );

        abort_if(
            $listing->sale_mode === 'auction'
                || $listing->auction()->exists(),
            403,
            'Produk lelang tidak dapat diedit melalui Kelola Produk.'
        );

        $store = Auth::user()->store;

        if (!$store) {
            abort(404, 'Data toko tidak ditemukan.');
        }

        $categories = Category::orderBy('name')->get();

        $listing->load('images', 'category');

        return view('seller.products.create', compact(
            'store',
            'categories',
            'listing'
        ));
    }


    /**
     * Memperbarui data produk.
     */
    public function update(Request $request, Listing $listing)
    {
        // Keamanan: seller hanya boleh mengedit produknya sendiri.
        abort_unless(
            $listing->seller_id === Auth::id(),
            403,
            'Kamu tidak memiliki akses untuk mengubah produk ini.'
        );
        abort_if(
            $listing->sale_mode === 'auction'
                || $listing->auction()->exists(),
            403,
            'Produk lelang tidak dapat diedit melalui Kelola Produk.'
        );

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'description' => [
                'required',
                'string',
            ],

            'item_condition' => [
                'required',
                'in:like_new,good,fair,needs_repair',
            ],

            'location' => [
                'required',
                'string',
                'max:150',
            ],

            'sale_mode' => [
                'required',
                'in:direct,barter',
            ],

            'price' => [
                'nullable',
                'required_if:sale_mode,direct,auction',
                'numeric',
                'min:0',
            ],

            'images' => [
                'nullable',
                'array',
                'max:5',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_images' => [
                'nullable',
                'array',
            ],

            'remove_images.*' => [
                'integer',
                'distinct',
                'exists:listing_images,id',
            ],
        ]);

        $removeIds = $validated['remove_images'] ?? [];
        $newImages = $validated['images'] ?? [];

        // Pastikan gambar yang dihapus benar-benar milik listing ini.
        $ownedImages = $listing->images()
            ->whereIn('id', $removeIds)
            ->get();

        if ($ownedImages->count() !== count($removeIds)) {
            abort(403, 'Gambar tidak valid.');
        }

        $remainingCount = $listing->images()->count()
            - $ownedImages->count()
            + count($newImages);

        if ($remainingCount < 1 || $remainingCount > 5) {
            return back()
                ->withInput()
                ->withErrors([
                    'images' => 'Produk harus memiliki 1 sampai 5 gambar.',
                ]);
        }

        $storedPaths = [];
        $deletedPaths = $ownedImages->pluck('image_path')->all();

        try {
            DB::transaction(function () use (
                $listing,
                $validated,
                $removeIds,
                $newImages,
                &$storedPaths
            ) {
                $listing = Listing::query()
                    ->lockForUpdate()
                    ->findOrFail($listing->id);

                abort_unless(
                    $listing->seller_id === Auth::id(),
                    403
                );

                abort_if(
                    $listing->sale_mode === 'auction'
                        || $listing->auction()->exists(),
                    403,
                    'Produk lelang tidak dapat diedit melalui Kelola Produk.'
                );
                // Update informasi produk.
                $listing->update([
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'item_condition' => $validated['item_condition'],
                    'location' => $validated['location'],
                    'sale_mode' => $validated['sale_mode'],
                    'price' => $validated['sale_mode'] === 'barter'
                        ? null
                        : $validated['price'],
                ]);

                // Hapus gambar yang dipilih seller.
                if (!empty($removeIds)) {
                    $listing->images()
                        ->whereIn('id', $removeIds)
                        ->delete();
                }

                // Upload gambar baru.
                foreach ($newImages as $image) {
                    $path = $image->store('listings', 'public');

                    $storedPaths[] = $path;

                    $listing->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                        'sort_order' => 0,
                    ]);
                }

                // Rapikan urutan gambar dan foto utama.
                $images = $listing->images()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                foreach ($images as $index => $image) {
                    $image->update([
                        'sort_order' => $index,
                        'is_primary' => $index === 0,
                    ]);
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedPaths);

            throw $e;
        }

        // Hapus file fisik setelah transaksi database berhasil.
        Storage::disk('public')->delete($deletedPaths);

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk milik seller.
     */
    public function destroy(Listing $listing)
    {
        abort_unless(
            $listing->seller_id === Auth::id(),
            403,
            'Kamu tidak memiliki akses untuk menghapus produk ini.'
        );

        
        DB::transaction(function () use ($listing) {

            $listing = Listing::query()
                ->lockForUpdate()
                ->findOrFail($listing->id);

            abort_unless(
                $listing->seller_id === Auth::id(),
                403
            );

            abort_if(
                $listing->sale_mode === 'auction'
                    || $listing->auction()->exists(),
                403,
                'Produk lelang tidak dapat dihapus melalui Kelola Produk.'
            );

            $listing->delete();

        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}
