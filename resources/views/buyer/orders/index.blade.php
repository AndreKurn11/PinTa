
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesanan Saya - PinTa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <style>
        :root {
            --primary: #9a5b3d;
            --primary-dark: #75432f;
            --primary-soft: #f5e9e2;
            --page: #f7f6f4;
            --text: #292521;
            --muted: #827b75;
            --line: #ebe7e3;
            --green: #287a55;
            --shadow: 0 8px 28px rgba(47, 36, 28, .06);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--page);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .material-symbols-outlined {
            font-size: 20px;
            vertical-align: middle;
        }

        /* Navbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            height: 76px;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--line);
        }

        .nav-inner {
            max-width: 1280px;
            height: 100%;
            margin: auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            font: 800 21px 'Plus Jakarta Sans';
        }

        .brand-name {
            font: 800 20px 'Plus Jakarta Sans';
        }

        .brand-sub {
            color: var(--muted);
            font-size: 11px;
            margin-top: 2px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-link {
            font-size: 13px;
            font-weight: 600;
            color: #625b55;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        /* Main */
        .page {
            max-width: 1100px;
            margin: auto;
            padding: 35px 28px 60px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 24px;
        }

        .breadcrumb a:hover {
            color: var(--primary);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font: 800 27px 'Plus Jakarta Sans';
            letter-spacing: -.7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .total-orders {
            padding: 10px 15px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Order Card */
        .order-list {
            display: grid;
            gap: 17px;
        }

        .order-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 17px;
            background: white;
            box-shadow: var(--shadow);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--line);
            flex-wrap: wrap;
        }

        .order-code {
            font-size: 13px;
            font-weight: 700;
        }

        .order-date {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .order-body {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px;
        }

        .product-image {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 13px;
            background: #f2f0ee;
            color: var(--muted);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image .material-symbols-outlined {
            font-size: 35px;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-type {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .product-type.barter {
            background: #f5eaff;
            color: #7542a8;
        }

        .product-type.auction {
            background: #fff2df;
            color: #a66a12;
        }

        .product-info h3 {
            font: 700 15px 'Plus Jakarta Sans';
            overflow-wrap: anywhere;
        }

        .product-info p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .seller-name {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .order-price {
            min-width: 160px;
            text-align: right;
        }

        .order-price small {
            color: var(--muted);
            font-size: 11px;
        }

        .order-price strong {
            display: block;
            margin-top: 6px;
            font: 800 17px 'Plus Jakarta Sans';
            color: var(--primary);
        }

        /* Footer Card */
        .order-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 20px;
            background: #fcfbfa;
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status.awaiting_payment {
            color: #a66a12;
            background: #fff3dc;
        }

        .status.cod_pending {
            color: #9a5b3d;
            background: #f5e9e2;
        }

        .status.cod_approved {
            color: #2563a6;
            background: #eaf3ff;
        }

        .status.cod_waiting_seller {
            color: #a66a12;
            background: #fff3dc;
        }

        .cod-confirm-wrap {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 12px;
        }

        .cod-confirm-btn {
            border: none;
            border-radius: 9px;
            padding: 11px 15px;
            background: #287a55;
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .cod-confirm-btn:hover {
            background: #1f6042;
        }

        .barter-action {
            width: 100%;
            margin-top: 12px;
        }

        .barter-action a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 9px;
            background: #7542a8;
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .barter-action a:hover {
            background: #60358c;
        }

        .barter-action p {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .cod-confirm-note {
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            background: #eaf7ef;
            color: #287a55;
            font-size: 11px;
            line-height: 1.7;
        }

        .cod-history {
            width: 100%;
            margin-top: 12px;
            padding: 15px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
        }

        .cod-history h4 {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .cod-history-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
            font-size: 11px;
        }

        .cod-history-item span {
            color: var(--muted);
        }

        .cod-history-item strong {
            text-align: right;
        }

        .cod-rejection {
            margin-top: 10px;
            padding: 10px;
            border-radius: 8px;
            background: #fff0ee;
            color: #b42318;
            font-size: 11px;
            line-height: 1.6;
        }

        .cod-completed {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 12px;
            padding: 10px;
            border-radius: 8px;
            background: #eaf7ef;
            color: #287a55;
            font-size: 11px;
            font-weight: 700;
        }

        .status.paid {
            color: #2563a6;
            background: #eaf3ff;
        }

        .status.shipped {
            color: #7542a8;
            background: #f5eaff;
        }

        .status.delivered,
        .status.completed {
            color: var(--green);
            background: #eaf7ef;
        }

        .status.cancelled,
        .status.disputed {
            color: #b42318;
            background: #fff0ee;
        }

        .payment-info {
            color: var(--muted);
            font-size: 11px;
        }

        /* Empty State */
        .empty-state {
            padding: 65px 20px;
            border: 1px dashed #d8cec7;
            border-radius: 18px;
            background: white;
            text-align: center;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            display: grid;
            place-items: center;
            margin: auto auto 17px;
            border-radius: 22px;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .empty-icon .material-symbols-outlined {
            font-size: 38px;
        }

        .empty-state h2 {
            font: 800 18px 'Plus Jakarta Sans';
        }

        .empty-state p {
            max-width: 380px;
            margin: 9px auto 20px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 18px;
            border-radius: 30px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        /* AUCTION PAYMENT POPUP */
        .auction-payment-action {
            width: 100%;
            margin-top: 12px;
            padding: 15px;
            border: 1px solid #f0dfc8;
            border-radius: 12px;
            background: #fffaf2;
        }

        .auction-payment-action p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .auction-payment-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border: none;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .auction-payment-btn:hover {
            background: var(--primary-dark);
        }

        .auction-payment-btn:disabled {
            opacity: .65;
            cursor: wait;
        }

        .auction-payment-success {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            border-radius: 9px;
            background: #eaf7ef;
            color: #287a55;
            font-size: 12px;
            line-height: 1.6;
        }

        .flash-error {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 10px;
            background: #fff0ee;
            color: #b42318;
            font-size: 13px;
            font-weight: 600;
        }


        .order-card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            width: 100%;
            margin-top: 4px;
        }

        .order-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 0 15px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fff;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .order-detail-btn:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        @media(max-width: 700px) {
            .order-card-actions { justify-content: stretch; }
            .order-detail-btn { width: 100%; }
        }

        /* Pagination */
        .pagination {
            margin-top: 25px;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav div:last-child {
            display: flex;
            justify-content: center;
        }

        .pagination a,
        .pagination span {
            border-radius: 8px !important;
        }

        .flash-success {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 10px;
            background: #eaf7ef;
            color: #287a55;
            font-size: 13px;
            font-weight: 600;
        }

        .footer {
            padding: 25px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
        }

        @media(max-width: 700px) {
            .topbar {
                height: auto;
            }

            .nav-inner {
                padding: 14px 18px;
            }

            .nav-actions {
                gap: 12px;
            }

            .nav-link {
                font-size: 11px;
            }

            .page {
                padding: 25px 16px 45px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .order-body {
                align-items: flex-start;
                flex-wrap: wrap;
                padding: 15px;
            }

            .product-image {
                width: 85px;
                height: 85px;
            }

            .product-info {
                width: calc(100% - 105px);
                flex: initial;
            }

            .order-price {
                width: 100%;
                text-align: left;
                padding-top: 12px;
                border-top: 1px solid var(--line);
            }

            .order-header,
            .order-footer {
                padding: 14px 15px;
            }
        }
    
.pinta-logo-tp{display:block;width:auto;height:62px;max-width:150px;object-fit:contain;flex:0 0 auto}
.brand:has(.pinta-logo-tp),.seller-brand:has(.pinta-logo-tp){display:flex;align-items:center;min-width:0}
@media(max-width:680px){.pinta-logo-tp{height:54px;max-width:112px}}


header.topbar,header.admin-topbar,header.seller-navbar,header.checkout-header,header.header{
    background-color:rgba(255,253,250,.97);
    border-bottom-color:#e9e3d9;
    box-shadow:0 5px 20px rgba(61,38,0,.045);
}
header.topbar a:hover,header.admin-topbar a:hover,header.seller-navbar a:hover,header.checkout-header a:hover,header.header a:hover{
    color:#648575;
}


.pinta-brand-copy{display:flex;flex-direction:column;justify-content:center;gap:2px;min-width:0;line-height:1.15;text-align:left}
.pinta-brand-copy strong{font-size:20px;font-weight:800;letter-spacing:-.4px;color:inherit}
.pinta-brand-copy small{font-size:10px;font-weight:600;letter-spacing:.35px;opacity:.72;color:inherit;white-space:nowrap}
.brand:has(.pinta-brand-copy),.seller-brand:has(.pinta-brand-copy){display:flex;align-items:center;gap:10px;text-decoration:none}
.brand:has(.auth-logo){display:flex;align-items:center;gap:12px;text-decoration:none}
@media(max-width:680px){.pinta-brand-copy strong{font-size:17px}.pinta-brand-copy small{font-size:9px}}
</style>
</head>

<body>

    {{-- Navbar --}}
    <header class="topbar">
        <div class="nav-inner">

            <a href="{{ route('dashboard') }}" class="brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a>

            <nav class="nav-actions">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    Beranda
                </a>

                <a href="{{ route('orders.index') }}" class="nav-link active">
                    Pesanan Saya
                </a>
            </nav>

        </div>
    </header>

    <main class="page">

        {{-- Breadcrumb --}}
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <span>/</span>
            <span>Pesanan Saya</span>
        </div>

        {{-- Heading --}}
        <div class="page-heading">
            <div>
                <h1>Pesanan Saya</h1>
                <p>Pantau dan lihat seluruh transaksi yang pernah kamu lakukan di PinTa.</p>
            </div>

            @if (session('success'))
                <div class="flash-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="flash-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="total-orders">
                {{ $orders->total() }} Pesanan
            </div>
        </div>

        {{-- Daftar Pesanan --}}
        @forelse ($orders as $order)

            @php
                $statusLabels = [
                    'awaiting_payment' => 'Menunggu Pembayaran',
                    'paid' => 'Sudah Dibayar',
                    'shipped' => 'Sedang Dikirim',
                    'delivered' => 'Sudah Diterima',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'disputed' => 'Dalam Sengketa',
                ];

                $typeLabels = [
                    'direct' => 'Pembelian Langsung',
                    'auction' => 'Lelang',
                    'barter' => 'Barter',
                ];

                $paymentLabels = [
                    'transfer' => 'Pembayaran Online',
                    'cod' => 'COD / Bayar saat bertemu',
                ];

                // Status yang ditampilkan disesuaikan dengan metode pembayaran.            
                $displayStatus = $order->status;
                $displayStatusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);

                if ($order->order_type === 'direct' && $order->payment_method === 'cod') {
                    if ($order->cod_status === 'pending_seller_approval') {
                        $displayStatus = 'cod_pending';
                        $displayStatusLabel = 'Menunggu Persetujuan Penjual';
                    } elseif ($order->cod_status === 'rejected') {
                        $displayStatus = 'cancelled';
                        $displayStatusLabel = 'Pengajuan COD Ditolak';
                    } elseif ($order->cod_status === 'approved') {
                        if ($order->status === 'completed') {
                            $displayStatus = 'completed';
                            $displayStatusLabel = 'Transaksi Selesai';
                        } elseif ($order->cod_buyer_confirmed_at !== null) {
                            $displayStatus = 'cod_waiting_seller';
                            $displayStatusLabel = 'Menunggu Konfirmasi Penjual';
                        } else {
                            $displayStatus = 'cod_approved';
                            $displayStatusLabel = 'COD Disetujui';
                        }
                    }
                }

                if ($order->order_type === 'barter') {
                    if ($order->status === 'completed') {
                        $displayStatus = 'completed';
                        $displayStatusLabel = 'Barter Selesai';
                    } elseif (in_array($order->status, ['cancelled', 'disputed'])) {
                        // Pertahankan status transaksi yang sudah ditutup.
                    } else {
                        $displayStatus = 'cod_pending';
                        $displayStatusLabel = 'Menunggu Serah Terima';
                    }
                }
                $product = $order->listing;
                $imagePath = $product?->primaryImage?->image_path;
            @endphp

            <div class="order-list">
                <article class="order-card">

                    {{-- Header Card --}}
                    <div class="order-header">
                        <div>
                            <div class="order-code">
                                <span class="material-symbols-outlined">
                                    receipt_long
                                </span>
                                {{ $order->order_code }}
                            </div>

                            <div class="order-date">
                                Dipesan pada
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <span class="status {{ $displayStatus }}">
                            <span class="material-symbols-outlined">
                                circle
                            </span>

                            {{ $displayStatusLabel }}
                        </span>
                    </div>

                    {{-- Body Card --}}
                    <div class="order-body">

                        <div class="product-image">
                            @if ($imagePath)
                                <img
                                    src="{{ asset('storage/' . $imagePath) }}"
                                    alt="{{ $product?->title ?? 'Produk' }}"
                                >
                            @else
                                <span class="material-symbols-outlined">
                                    inventory_2
                                </span>
                            @endif
                        </div>

                        <div class="product-info">

                            <span class="product-type {{ $order->order_type }}">
                                {{ $typeLabels[$order->order_type] ?? ucfirst($order->order_type) }}
                            </span>

                            <h3>
                                {{ $product?->title ?? 'Produk tidak tersedia' }}
                            </h3>

                            <p class="seller-name">
                                <span class="material-symbols-outlined">
                                    store
                                </span>

                                Penjual:
                                {{ $order->seller?->name ?? 'Tidak tersedia' }}
                            </p>

                        </div>

                        <div class="order-price">
                            <small>Total Pesanan</small>

                            <strong>
                                Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                    {{-- Footer Card --}}
                    <div class="order-footer">

                        <div class="payment-info">
                            Metode pembayaran:
                            <strong>
                                {{ $paymentLabels[$order->payment_method] ?? 'Belum ditentukan' }}
                            </strong>
                        </div>

                        @if ($order->payment_method === 'cod')
                            <div class="payment-info">
                                Status COD:
                                <strong>
                                    @if ($order->cod_status === 'pending_seller_approval')
                                        Menunggu persetujuan penjual
                                    @else
                                        {{ ucfirst(str_replace('_', ' ', $order->cod_status ?? 'Belum ditentukan')) }}
                                    @endif
                                </strong>
                            </div>

                            @if ($order->meeting_location)
                                <div class="payment-info">
                                    Lokasi pertemuan:
                                    <strong>{{ $order->meeting_location }}</strong>
                                </div>
                            @endif

                            @if ($order->meeting_datetime)
                                <div class="payment-info">
                                    Jadwal pertemuan:
                                    <strong>
                                        {{ $order->meeting_datetime->format('d M Y, H:i') }}
                                    </strong>
                                </div>
                            @endif
                        @endif

                        <div class="payment-info">
                            Harga produk:
                            <strong>
                                Rp {{ number_format((float) $order->item_amount, 0, ',', '.') }}
                            </strong>
                        </div>

                        @if ($order->payment_method === 'transfer' && $order->latestPayment)
                            <div class="payment-info">
                                Status pembayaran:
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $order->latestPayment->status)) }}
                                </strong>
                            </div>
                        @endif

                        {{-- PEMBAYARAN PEMENANG LELANG --}}
                        @if ($order->order_type === 'auction' && $order->payment_method === 'transfer')
                            @if ($order->status === 'awaiting_payment')
                                <div class="auction-payment-action">
                                    <p>
                                        <strong>Selamat, kamu memenangkan lelang!</strong><br>
                                        Selesaikan pembayaran agar penjual dapat memproses pesanan.
                                    </p>
                                    <p>
                                        Total pembayaran:
                                        <strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                                    </p>
                                    <form
                                        action="{{ route('orders.auction.payment', ['order' => $order->id], false) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <button
                                            type="button"
                                            class="auction-payment-btn"
                                            onclick="payAuction({{ $order->id }}, this)"
                                        >
                                            <span class="material-symbols-outlined">payments</span>
                                            Bayar Sekarang
                                        </button>
                                    </form>
                                </div>
                            @elseif ($order->status === 'paid')
                                <div class="auction-payment-success">
                                    <strong>✓ Pembayaran berhasil!</strong><br>
                                    Pesanan sedang menunggu proses penjual.
                                </div>
                            @endif
                        @endif

                        @if ($order->order_type === 'direct' && $order->payment_method === 'cod')

                            <div class="cod-history">

                                <h4>Riwayat Transaksi COD</h4>

                                <div class="cod-history-item">
                                    <span>Pengajuan COD</span>
                                    <strong>
                                        {{ $order->cod_status === 'rejected' ? 'Ditolak' : 'Diajukan' }}
                                    </strong>
                                </div>

                                @if ($order->cod_approved_at)
                                    <div class="cod-history-item">
                                        <span>Disetujui penjual</span>
                                        <strong>
                                            {{ $order->cod_approved_at->format('d M Y, H:i') }}
                                        </strong>
                                    </div>
                                @endif

                                @if ($order->cod_buyer_confirmed_at)
                                    <div class="cod-history-item">
                                        <span>Konfirmasi pembeli</span>
                                        <strong>
                                            {{ $order->cod_buyer_confirmed_at->format('d M Y, H:i') }}
                                        </strong>
                                    </div>
                                @endif

                                @if ($order->cod_seller_confirmed_at)
                                    <div class="cod-history-item">
                                        <span>Konfirmasi penjual</span>
                                        <strong>
                                            {{ $order->cod_seller_confirmed_at->format('d M Y, H:i') }}
                                        </strong>
                                    </div>
                                @endif

                                @if ($order->cod_status === 'rejected')
                                    <div class="cod-rejection">
                                        <strong>Alasan penolakan:</strong>
                                        {{ $order->cod_rejection_reason ?? 'Tidak ada alasan yang diberikan.' }}
                                    </div>
                                @endif

                                @if ($order->status === 'completed')
                                    <div class="cod-completed">
                                        <span class="material-symbols-outlined">check_circle</span>
                                        Transaksi COD berhasil diselesaikan.
                                    </div>
                                @endif

                            </div>

                        @endif

                        {{-- AKSI KHUSUS BARTER --}}
                        @if ($order->order_type === 'barter' && $order->barter_offer_id)
                            <div class="barter-action">
                                @if ($order->status === 'completed')
                                    <p>
                                        <strong>Barter berhasil diselesaikan.</strong>
                                        Kedua pihak telah mengonfirmasi pertukaran.
                                    </p>
                                @else
                                    <p>
                                        Penawaran barter telah diterima.
                                        Lanjutkan ke halaman serah terima untuk melakukan konfirmasi.
                                    </p>
                                @endif

                                <a href="{{ route('barter.handover.show', $order->id) }}">
                                    <span class="material-symbols-outlined">handshake</span>
                                    {{ $order->status === 'completed'
                                        ? 'Lihat Detail Barter'
                                        : 'Konfirmasi Serah Terima Barter' }}
                                </a>
                            </div>
                        @endif

                        <div class="order-card-actions">
                            <a href="{{ route('orders.show', $order->id) }}" class="order-detail-btn">
                                <span class="material-symbols-outlined">receipt_long</span>
                                Lihat Detail Pesanan
                            </a>
                        </div>
                    </div>

                </article>
            </div>

        @empty

            {{-- Jika belum ada pesanan --}}
            <div class="empty-state">

                <div class="empty-icon">
                    <span class="material-symbols-outlined">
                        shopping_bag
                    </span>
                </div>

                <h2>Belum Ada Pesanan</h2>

                <p>
                    Kamu belum memiliki transaksi di PinTa.
                    Yuk, temukan produk menarik dan mulai bertransaksi!
                </p>

                <a href="{{ route('dashboard') }}" class="btn-primary">
                    <span class="material-symbols-outlined">
                        shopping_bag
                    </span>
                    Jelajahi Produk
                </a>

            </div>

        @endforelse

        {{-- Pagination --}}
        @if ($orders->hasPages())
            <div class="pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} PinTa - Pasar Mahasiswa
    </footer>

    {{-- Midtrans Snap Sandbox --}}
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>
        async function payAuction(orderId, button) {
            const form = button.closest('form');
            const tokenInput = form?.querySelector('input[name="_token"]');

            if (!window.snap) {
                alert('Midtrans Snap belum berhasil dimuat. Periksa koneksi atau Client Key.');
                console.error('window.snap tidak tersedia.');
                return;
            }

            if (!form || !tokenInput) {
                alert('Form pembayaran atau CSRF token tidak ditemukan.');
                return;
            }

            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = 'Menyiapkan pembayaran...';

            try {
                console.log('Payment URL:', form.action);
                console.log('Current origin:', window.location.origin);

                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': tokenInput.value
                    }
                });

                const responseText = await response.text();
                let data;

                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('Respons server bukan JSON:', responseText);
                    throw new Error('Server mengirim respons yang tidak valid. Periksa log Laravel.');
                }

                if (!response.ok) {
                    throw new Error(data.message || `Permintaan pembayaran gagal (HTTP ${response.status}).`);
                }

                if (!data.snap_token) {
                    throw new Error(data.message || 'Snap Token tidak ditemukan.');
                }

                button.disabled = false;
                button.innerHTML = originalText;

                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        alert('Pembayaran berhasil!');
                        window.location.reload();
                    },
                    onPending: function(result) {
                        alert('Pembayaran sedang menunggu konfirmasi.');
                        window.location.reload();
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba kembali.');
                        console.error('Midtrans error:', result);
                    },
                    onClose: function() {
                        console.log('Popup Midtrans ditutup oleh pengguna.');
                    }
                });
            } catch (error) {
                console.error('Auction Payment Error:', error);
                alert(error.message || 'Terjadi kesalahan saat menyiapkan pembayaran.');
                button.disabled = false;
                button.innerHTML = originalText;
            }
        }
    </script>

</body>
</html>
