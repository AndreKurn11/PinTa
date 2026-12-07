<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\SellerRegistrationController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SellerApprovalController;
use App\Http\Controllers\Admin\AuctionSimulationController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerProductController;

use App\Http\Controllers\Buyer\ProductController;
use App\Http\Controllers\Buyer\DirectCheckoutController;
use App\Http\Controllers\Buyer\DirectPaymentController;

use App\Http\Controllers\Buyer\BarterCheckoutController;
use App\Http\Controllers\Buyer\BarterOfferController;
use App\Http\Controllers\Seller\SellerBarterController;
use App\Http\Controllers\BarterHandoverController;
<<<<<<< HEAD
<<<<<<< HEAD
=======
=======

>>>>>>> 4591e67 (menambahkan fitur simulasi lelang selesai)
use App\Http\Controllers\Buyer\BidController;
use App\Http\Controllers\Seller\SellerAuctionController;
use App\Http\Controllers\Buyer\MyAuctionController;
use App\Http\Controllers\Buyer\AuctionPaymentController;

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
        ->middleware('throttle:5,1')
        ->name('login.store');

    // Verifikasi OTP login
    Route::get('/login/otp', [LoginController::class, 'showOtp'])
        ->name('login.otp');

    Route::post('/login/otp', [LoginController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('login.otp.verify');

    Route::post('/login/otp/resend', [LoginController::class, 'resendOtp'])
        ->middleware('throttle:3,1')
        ->name('login.otp.resend');
});


// ==========================================
// EMAIL VERIFICATION ROUTES
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});


// ==========================================
// BUYER ROUTES
// ==========================================

Route::middleware(['auth', 'verified', 'role:pembeli'])->group(function () {

    Route::get('/checkout', function () {
        return 'Halaman Checkout Pembeli';
    })->name('checkout');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('orders.show');

    Route::post('/orders/{order}/direct/payment', [DirectPaymentController::class, 'pay'])
        ->whereNumber('order')
        ->name('orders.direct.payment');

    Route::post('/orders/{order}/cod/confirm-received', [
        OrderController::class,
        'confirmCodReceived'
    ])
        ->whereNumber('order')
        ->name('orders.cod.confirm-received');


    // Pendaftaran menjadi penjual

    Route::get('/seller/register', [
        SellerRegistrationController::class,
        'create'
    ])->name('seller.register');

    Route::post('/seller/register', [
        SellerRegistrationController::class,
        'store'
    ])->name('seller.register.store');


    // ==========================================
    // BARTER CHECKOUT ROUTES
    // ==========================================

    Route::get('/barter/checkout/{listing}', [
        BarterCheckoutController::class,
        'create'
    ])
        ->whereNumber('listing')
        ->name('barter.checkout.create');

    Route::post('/barter/checkout/{listing}', [
        BarterCheckoutController::class,
        'store'
    ])
        ->whereNumber('listing')
        ->name('barter.checkout.store');

    Route::get('/barter/checkout/drafts/{draft}', [
        BarterCheckoutController::class,
        'ready'
    ])
        ->whereNumber('draft')
        ->name('barter.checkout.ready');


    // ==========================================
    // BARTER OFFER ROUTES
    // ==========================================

    Route::get('/barter/offers', [
        BarterOfferController::class,
        'index'
    ])->name('barter.offers.index');

    Route::get('/barter/checkout/drafts/{draft}/offer', [
        BarterOfferController::class,
        'create'
    ])
        ->whereNumber('draft')
        ->name('barter.offers.create');

    Route::post('/barter/checkout/drafts/{draft}/offer', [
        BarterOfferController::class,
        'store'
    ])
        ->whereNumber('draft')
        ->name('barter.offers.store');

    Route::get('/barter/offers/{offer}', [
        BarterOfferController::class,
        'show'
    ])
        ->whereNumber('offer')
        ->name('barter.offers.show');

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

    Route::get('/my-auctions', [
        MyAuctionController::class,
        'index'
    ])->name('auction.mine.index');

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

<<<<<<< HEAD
>>>>>>> 4591e67 (menambahkan fitur simulasi lelang selesai)
=======
<<<<<<< HEAD
>>>>>>> 7619654 (Penyesuaian tampilan lelang tahap 1/5)
=======
    
    
=======
>>>>>>> 56146b1 (menambahkan modul pembayaran pada penjualan lelang)
    Route::get('/my-auctions/{auction}/order', [
        MyAuctionController::class,
        'order'
    ])
        ->whereNumber('auction')
        ->name('auction.mine.order');

<<<<<<< HEAD
>>>>>>> bffcb5e (final revisi dari modul lelang yang sudah disesuaikan 4/4)
>>>>>>> refs/rewritten/main-3
=======
    // PEMBAYARAN PEMENANG LELANG
    Route::post('/orders/{order}/auction/payment', [
        AuctionPaymentController::class,
        'pay'
    ])
        ->whereNumber('order')
        ->name('orders.auction.payment');
>>>>>>> 56146b1 (menambahkan modul pembayaran pada penjualan lelang)

    // ==========================================
    // DIRECT CHECKOUT ROUTES
    // ==========================================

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

<<<<<<< HEAD
>>>>>>> 06fa65f (Tahap 2 & 3 penyesuaian alur direct)
    // Menyimpan pesanan Direct.
=======
>>>>>>> 4591e67 (menambahkan fitur simulasi lelang selesai)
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

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');


        // SIMULASI PENUTUPAN LELANG

        Route::post('/auctions/{auction}/simulate-close', [
            AuctionSimulationController::class,
            'forceClose'
        ])
            ->whereNumber('auction')
            ->name('auctions.simulate-close');


        // Daftar pendaftaran penjual

        Route::get('/seller-registrations', [
            SellerApprovalController::class,
            'index'
        ])->name('seller-registrations.index');

        Route::get('/seller-registrations/{id}', [
            SellerApprovalController::class,
            'show'
        ])->name('seller-registrations.show');

        Route::post('/seller-registrations/{id}/approve', [
            SellerApprovalController::class,
            'approve'
        ])->name('seller-registrations.approve');

        Route::post('/seller-registrations/{id}/reject', [
            SellerApprovalController::class,
            'reject'
        ])->name('seller-registrations.reject');
    });


// ==========================================
// SELLER ROUTES
// ==========================================

Route::middleware(['auth', 'verified', 'role:penjual'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        // Dashboard Penjual

        Route::get('/dashboard', [
            SellerDashboardController::class,
            'index'
        ])->name('dashboard');


        // ==========================================
        // SELLER DIRECT ORDER ROUTES
        // ==========================================

        Route::get('/direct-orders', [
            SellerDirectOrderController::class,
            'index'
        ])->name('direct-orders.index');

        Route::post('/direct-orders/{order}/approve', [
            SellerDirectOrderController::class,
            'approve'
        ])
            ->whereNumber('order')
            ->name('direct-orders.approve');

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


        // ==========================================
        // SELLER PRODUCT ROUTES
        // ==========================================

        Route::get('/products', [
            SellerProductController::class,
            'index'
        ])->name('products.index');

        Route::get('/products/create', [
            SellerProductController::class,
            'create'
        ])->name('products.create');

        Route::post('/products', [
            SellerProductController::class,
            'store'
        ])->name('products.store');

        Route::get('/products/{listing}/edit', [
            SellerProductController::class,
            'edit'
        ])
            ->whereNumber('listing')
            ->name('products.edit');

        Route::put('/products/{listing}', [
            SellerProductController::class,
            'update'
        ])
            ->whereNumber('listing')
            ->name('products.update');

        Route::delete('/products/{listing}', [
            SellerProductController::class,
            'destroy'
        ])
            ->whereNumber('listing')
            ->name('products.destroy');


        // ==========================================
        // SELLER BARTER ROUTES
        // ==========================================

        Route::get('/barter', [
            SellerBarterController::class,
            'index'
        ])->name('barter.index');

        Route::get('/barter/{offer}', [
            SellerBarterController::class,
            'show'
        ])
            ->whereNumber('offer')
            ->name('barter.show');

        Route::post('/barter/{offer}/accept', [
            SellerBarterController::class,
            'accept'
        ])
            ->whereNumber('offer')
            ->name('barter.accept');

        Route::post('/barter/{offer}/reject', [
            SellerBarterController::class,
            'reject'
        ])
            ->whereNumber('offer')
            ->name('barter.reject');

        Route::get('/barter/{offer}/items/{item}/photo', [
            SellerBarterController::class,
            'photo'
        ])
            ->whereNumber('offer')
            ->whereNumber('item')
            ->name('barter.photo');

<<<<<<< HEAD
<<<<<<< HEAD
=======
=======

>>>>>>> 4591e67 (menambahkan fitur simulasi lelang selesai)
        // ==========================================
        // SELLER AUCTION ROUTES
        // ==========================================

        Route::get('/auctions', [
            SellerAuctionController::class,
            'index'
        ])->name('auctions.index');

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

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/barter/handover/{order}', [
        BarterHandoverController::class,
        'show'
    ])
        ->whereNumber('order')
        ->name('barter.handover.show');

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

Route::middleware('auth')->group(function () {

    // Pengaturan akun

    Route::get('/account', [
        AccountController::class,
        'edit'
    ])->name('account.edit');

    Route::put('/account', [
        AccountController::class,
        'update'
    ])->name('account.update');


    // Logout

    Route::post('/logout', [
        LoginController::class,
        'destroy'
    ])->name('logout');
});
