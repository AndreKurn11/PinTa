<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SellerRegistrationController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SellerApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerProductController;

use App\Http\Controllers\Buyer\ProductController;
use App\Http\Controllers\Buyer\DirectCheckoutController;

use App\Http\Controllers\Buyer\BarterCheckoutController;
use App\Http\Controllers\Buyer\BarterOfferController;
use App\Http\Controllers\Seller\SellerBarterController;
use App\Http\Controllers\BarterHandoverController;
<<<<<<< HEAD
=======
use App\Http\Controllers\Buyer\BidController;
use App\Http\Controllers\Seller\SellerAuctionController;
use App\Http\Controllers\Buyer\MyAuctionController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Seller\SellerDirectOrderController;
use App\Http\Controllers\MidtransNotificationController;

>>>>>>> 06fa65f (Tahap 2 & 3 penyesuaian alur direct)

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/products/{listing}', [ProductController::class, 'show'])
    ->whereNumber('listing')
    ->name('products.show');

Route::post('/midtrans/notification', [
    MidtransNotificationController::class,
    'handle'
])->name('midtrans.notification');

// ==========================================
// GUEST ROUTES
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});


// ==========================================
// BUYER ROUTES
// ==========================================

Route::middleware(['auth', 'role:pembeli'])->group(function () {

    Route::get('/checkout', function () {
        return 'Halaman Checkout Pembeli';
    })->name('checkout');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders/{order}/cod/confirm-received', [
        OrderController::class,
        'confirmCodReceived'
    ])
        ->whereNumber('order')
        ->name('orders.cod.confirm-received');

    // Pendaftaran menjadi penjual
    Route::get('/seller/register', [SellerRegistrationController::class, 'create'])
        ->name('seller.register');

    Route::post('/seller/register', [SellerRegistrationController::class, 'store'])
        ->name('seller.register.store');

    // Menampilkan halaman checkout barter
    Route::get('/barter/checkout/{listing}', [
        BarterCheckoutController::class,
        'create'
    ])
        ->whereNumber('listing')
        ->name('barter.checkout.create');

    // Menyimpan checkout barter
    Route::post('/barter/checkout/{listing}', [
        BarterCheckoutController::class,
        'store'
    ])
        ->whereNumber('listing')
        ->name('barter.checkout.store');

    // Menampilkan hasil checkout
    Route::get('/barter/checkout/drafts/{draft}', [
        BarterCheckoutController::class,
        'ready'
    ])
        ->whereNumber('draft')
        ->name('barter.checkout.ready');

    // ==========================================
    // BARTER OFFER ROUTES
    // ==========================================

    // Daftar penawaran barter milik pembeli.
    Route::get('/barter/offers', [
        BarterOfferController::class,
        'index'
    ])->name('barter.offers.index');

    // Menampilkan form pengajuan barter.
    Route::get('/barter/checkout/drafts/{draft}/offer', [
        BarterOfferController::class,
        'create'
    ])
        ->whereNumber('draft')
        ->name('barter.offers.create');

    // Menyimpan pengajuan barter.
    Route::post('/barter/checkout/drafts/{draft}/offer', [
        BarterOfferController::class,
        'store'
    ])
        ->whereNumber('draft')
        ->name('barter.offers.store');

    // Menampilkan detail penawaran.
    Route::get('/barter/offers/{offer}', [
        BarterOfferController::class,
        'show'
    ])
        ->whereNumber('offer')
        ->name('barter.offers.show');

    // Menampilkan foto barang tawaran.
    Route::get('/barter/offers/{offer}/items/{item}/photo', [
        BarterOfferController::class,
        'photo'
    ])
        ->whereNumber('offer')
        ->whereNumber('item')
        ->name('barter.offers.photo');

<<<<<<< HEAD
=======

    // ==========================================
    // AUCTION BID ROUTES
    // ==========================================

    Route::post('/auctions/{listing}/bids', [
        BidController::class,
        'store'
    ])
        ->whereNumber('listing')
        ->name('auction.bids.store');


    // ==========================================
    // MY AUCTION ROUTES
    // ==========================================

    // Daftar lelang yang diikuti pembeli.
    Route::get('/my-auctions', [
        MyAuctionController::class,
        'index'
    ])->name('auction.mine.index');

    // Detail lelang dan riwayat penawaran pribadi.
    Route::get('/my-auctions/{auction}', [
        MyAuctionController::class,
        'show'
    ])
        ->whereNumber('auction')
<<<<<<< HEAD
        ->name('auction.mine.show')
        ->whereNumber('offer')
        ->whereNumber('item')
        ->name('barter.offers.photo');
<<<<<<< HEAD
>>>>>>> 8a57ac3 (fitur: menambahkan fungsionalitas pengaturan akun dengan pembaruan profil dan unggah avatar)
=======
=======
        ->name('auction.mine.show');
<<<<<<< HEAD
>>>>>>> 7619654 (Penyesuaian tampilan lelang tahap 1/5)
=======
    
    
    Route::get('/my-auctions/{auction}/order', [
        MyAuctionController::class, 'order'
    ])
        ->whereNumber('auction')
        ->name('auction.mine.order');

>>>>>>> bffcb5e (final revisi dari modul lelang yang sudah disesuaikan 4/4)

    // ==========================================
    // DIRECT CHECKOUT ROUTES
    // ==========================================

    // Menampilkan halaman checkout produk Direct.
    Route::get('/checkout/direct/{listing}', [
        DirectCheckoutController::class,
        'create'
    ])
        ->whereNumber('listing')
        ->name('direct.checkout.create');
<<<<<<< HEAD
<<<<<<< HEAD
>>>>>>> 862297c (halaman checkout untuk pembelian tipe direct)
=======
        
=======

>>>>>>> 06fa65f (Tahap 2 & 3 penyesuaian alur direct)
    // Menyimpan pesanan Direct.
    Route::post('/checkout/direct/{listing}', [
        DirectCheckoutController::class,
        'store'
    ])
        ->whereNumber('listing')
        ->name('direct.checkout.store');
>>>>>>> 1c86b74 (menambahkan halaman checkout pada pembelian direct)
});



// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar pendaftaran penjual
        Route::get('/seller-registrations', [SellerApprovalController::class, 'index'])
            ->name('seller-registrations.index');

        // Detail pendaftaran
        Route::get('/seller-registrations/{id}', [SellerApprovalController::class, 'show'])
            ->name('seller-registrations.show');

        // Menyetujui pendaftaran
        Route::post('/seller-registrations/{id}/approve', [SellerApprovalController::class, 'approve'])
            ->name('seller-registrations.approve');

        // Menolak pendaftaran
        Route::post('/seller-registrations/{id}/reject', [SellerApprovalController::class, 'reject'])
            ->name('seller-registrations.reject');
    });


// ==========================================
// SELLER ROUTES
// ==========================================

Route::middleware(['auth', 'role:penjual'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        // Dashboard Penjual
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar pengajuan COD.
        Route::get('/direct-orders', [
            SellerDirectOrderController::class,
            'index'
        ])->name('direct-orders.index');

        // Menyetujui pengajuan COD.
        Route::post('/direct-orders/{order}/approve', [
            SellerDirectOrderController::class,
            'approve'
        ])
            ->whereNumber('order')
            ->name('direct-orders.approve');

        // Menolak pengajuan COD.
        Route::post('/direct-orders/{order}/reject', [
            SellerDirectOrderController::class,
            'reject'
        ])
            ->whereNumber('order')
            ->name('direct-orders.reject');

        Route::post('/direct-orders/{order}/confirm-payment-received', [
            SellerDirectOrderController::class,
            'confirmCodPaymentReceived'
        ])
            ->whereNumber('order')
            ->name('direct-orders.confirm-payment-received');

        // Katalog Produk
        Route::get('/products', [SellerProductController::class, 'index'])
            ->name('products.index');

        // Form tambah produk
        Route::get('/products/create', [SellerProductController::class, 'create'])
            ->name('products.create');

        // Simpan produk
        Route::post('/products', [SellerProductController::class, 'store'])
            ->name('products.store');

        // Form edit produk
        Route::get('/products/{listing}/edit', [SellerProductController::class, 'edit'])
            ->whereNumber('listing')
            ->name('products.edit');

        // Update produk
        Route::put('/products/{listing}', [SellerProductController::class, 'update'])
            ->whereNumber('listing')
            ->name('products.update');

        // Hapus produk
        Route::delete('/products/{listing}', [
            SellerProductController::class,
            'destroy'
        ])
            ->whereNumber('listing')
            ->name('products.destroy');

        // ==========================================
        // SELLER BARTER ROUTES
        // ==========================================

        // Daftar pengajuan barter.
        Route::get('/barter', [
            SellerBarterController::class,
            'index'
        ])->name('barter.index');

        // Detail pengajuan barter.
        Route::get('/barter/{offer}', [
            SellerBarterController::class,
            'show'
        ])
            ->whereNumber('offer')
            ->name('barter.show');

        // Menerima penawaran barter.
        Route::post('/barter/{offer}/accept', [
            SellerBarterController::class,
            'accept'
        ])
            ->whereNumber('offer')
            ->name('barter.accept');

        // Menolak penawaran barter.
        Route::post('/barter/{offer}/reject', [
            SellerBarterController::class,
            'reject'
        ])
            ->whereNumber('offer')
            ->name('barter.reject');

        // Menampilkan foto barang penawaran.
        Route::get('/barter/{offer}/items/{item}/photo', [
            SellerBarterController::class,
            'photo'
        ])
            ->whereNumber('offer')
            ->whereNumber('item')
            ->name('barter.photo');

<<<<<<< HEAD
=======
        // ==========================================
        // SELLER AUCTION ROUTES
        // ==========================================

        // Daftar lelang milik penjual.
        Route::get('/auctions', [
            SellerAuctionController::class,
            'index'
        ])->name('auctions.index');

        // Detail dan riwayat penawaran lelang.
        Route::get('/auctions/{auction}', [
            SellerAuctionController::class,
            'show'
        ])
            ->whereNumber('auction')
            ->name('auctions.show');
>>>>>>> 8a57ac3 (fitur: menambahkan fungsionalitas pengaturan akun dengan pembaruan profil dan unggah avatar)
    });


// ==========================================
// BARTER HANDOVER ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/barter/handover/{order}', [
        BarterHandoverController::class,
        'show'
    ])
        ->whereNumber('order')
        ->name('barter.handover.show');

    Route::post('/barter/handover/{order}/send', [
        BarterHandoverController::class,
        'send'
    ])
        ->whereNumber('order')
        ->name('barter.handover.send');

    Route::post('/barter/handover/{order}/receive', [
        BarterHandoverController::class,
        'receive'
    ])
        ->whereNumber('order')
        ->name('barter.handover.receive');

    Route::post('/barter/offers/{offer}/cancel', [
        BarterHandoverController::class,
        'cancel'
    ])
        ->whereNumber('offer')
        ->name('barter.offers.cancel');
});


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

// AUTHENTICATED ROUTES

Route::middleware('auth')->group(function () {

    // Pengaturan akun
    Route::get('/account', [AccountController::class, 'edit'])
        ->name('account.edit');

    Route::put('/account', [AccountController::class, 'update'])
        ->name('account.update');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
