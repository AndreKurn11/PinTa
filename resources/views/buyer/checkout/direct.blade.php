<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <title>Checkout Pembelian - PinTa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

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

        input, textarea, button {
            font: inherit;
        }

        .header {
            background: white;
            border-bottom: 1px solid var(--line);
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font: 800 21px 'Plus Jakarta Sans';
            color: var(--primary);
        }

        .back-link {
            font-size: 13px;
            color: var(--muted);
            font-weight: 600;
        }

        .checkout-wrap {
            max-width: 1160px;
            margin: 32px auto;
            padding: 0 20px 50px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .page-title {
            font: 800 27px 'Plus Jakarta Sans';
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, 1fr);
            gap: 24px;
            align-items: start;
        }

        .checkout-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 23px;
            margin-bottom: 18px;
        }

        .checkout-card h2 {
            font: 700 17px 'Plus Jakarta Sans';
            margin-bottom: 19px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .section-heading .material-symbols-outlined {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ded9d4;
            border-radius: 10px;
            outline: none;
            background: white;
            color: var(--text);
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px #9a5b3d15;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 95px;
        }

        .form-hint {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-top: 6px;
        }

        .buyer-info {
            background: #faf9f8;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .buyer-info strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .buyer-info p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .product-box {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .product-image {
            width: 105px;
            height: 105px;
            border-radius: 12px;
            object-fit: cover;
            background: #f2f0ee;
            flex-shrink: 0;
        }

        .product-placeholder {
            display: grid;
            place-items: center;
            color: var(--muted);
            font-size: 30px;
        }

        .product-badge {
            display: inline-block;
            padding: 5px 10px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .product-name {
            font: 700 15px 'Plus Jakarta Sans';
            margin-bottom: 6px;
        }

        .product-meta {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .product-price {
            color: var(--primary);
            font-size: 14px;
            font-weight: 700;
            margin-top: 8px;
        }

        .seller-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            background: #faf9f8;
            border-radius: 12px;
        }

        .seller-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .seller-box strong {
            font-size: 13px;
        }

        .seller-box p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        /* Pilihan metode pembayaran */
        .payment-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .payment-option {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .payment-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-option-content {
            height: 100%;
            border: 1px solid #ded9d4;
            border-radius: 12px;
            padding: 16px;
            transition: .2s ease;
        }

        .payment-option input:checked + .payment-option-content {
            border: 2px solid var(--primary);
            background: #fcf8f5;
            padding: 15px;
        }

        .payment-option-content:hover {
            border-color: var(--primary);
        }

        .payment-option-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .payment-option-content strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .payment-option-content p {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.6;
        }

        .payment-option input:focus-visible + .payment-option-content {
            outline: 3px solid #9a5b3d40;
        }

        .conditional-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .conditional-section[hidden] {
            display: none !important;
        }

        .conditional-title {
            font: 700 14px 'Plus Jakarta Sans';
            margin-bottom: 15px;
        }

        .method-info {
            display: flex;
            gap: 10px;
            padding: 13px;
            border-radius: 11px;
            background: #f5f9ff;
            color: #315c8c;
            margin-top: 15px;
        }

        .method-info .material-symbols-outlined {
            font-size: 20px;
        }

        .method-info p {
            font-size: 11px;
            line-height: 1.6;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid var(--line);
            font-size: 13px;
        }

        .summary-row span {
            color: var(--muted);
        }

        .summary-row strong {
            text-align: right;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 0;
            font-weight: 700;
        }

        .summary-total strong {
            color: var(--primary);
            font: 800 21px 'Plus Jakarta Sans';
        }

        .payment-info {
            padding: 14px;
            border: 1px solid #d6e9dc;
            background: #f0faf3;
            color: var(--green);
            border-radius: 12px;
            margin-top: 15px;
        }

        .payment-info strong {
            font-size: 12px;
        }

        .payment-info p {
            font-size: 11px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .checkout-button {
            display: flex;
            width: 100%;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: 0;
            border-radius: 30px;
            background: var(--primary);
            color: white;
            padding: 14px;
            font-weight: 700;
            font-size: 13px;
            margin-top: 18px;
            cursor: pointer;
            transition: .2s ease;
        }

        .checkout-button:hover {
            background: var(--primary-dark);
        }

        .checkout-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .error-box {
            background: #fff0f0;
            color: #b42318;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .field-error {
            color: #b42318;
            font-size: 11px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--line);
            background: white;
        }

        @media(max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .checkout-wrap {
                padding: 0 13px 30px;
                margin-top: 22px;
            }

            .checkout-card {
                padding: 17px;
            }

            .page-title {
                font-size: 23px;
            }

            .header {
                padding: 16px;
            }

            .product-image {
                width: 85px;
                height: 85px;
            }

            .payment-options {
                grid-template-columns: 1fr;
            }
        }
    .pinta-brand{display:flex;align-items:center;text-decoration:none}
.pinta-brand .pinta-logo-tp{height:58px;width:auto;max-width:112px;object-fit:contain}
@media(max-width:600px){.pinta-brand .pinta-logo-tp{height:48px;max-width:92px}}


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

<header class="header">
    <a href="{{ route('products.show', $product->id) }}" class="back-link">
        ← Kembali ke Produk
    </a>

    <a href="{{ route('dashboard') }}" class="brand pinta-brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a>
</header>

<main class="checkout-wrap">

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data checkout:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p class="breadcrumb">Beranda / Detail Produk / Checkout</p>

    <h1 class="page-title">Checkout Pembelian</h1>

    <p class="page-subtitle">
        Periksa detail produk dan pilih cara pembayaran yang kamu inginkan.
    </p>

    @php
        $photo = $product->primaryImage ?? $product->images->first();

        $price = (float) $product->price;
        $serviceFee = 0;
        $shippingFee = 0;
        $total = $price + $serviceFee + $shippingFee;

        $selectedMethod = old('payment_method', '');
    @endphp

    <form action="{{ route('direct.checkout.store', $product->id) }}"
          method="POST"
          id="directCheckoutForm">

        @csrf

        <div class="checkout-grid">

            {{-- KOLOM KIRI --}}
            <div>

                {{-- INFORMASI PEMBELI --}}
                <section class="checkout-card">

                    <h2 class="section-heading">
                        <span class="material-symbols-outlined">person</span>
                        Informasi Pembeli
                    </h2>

                    <div class="buyer-info">
                        <strong>{{ $user->name }}</strong>
                        <p>{{ $user->email }}</p>
                        <p>{{ $user->phone ?: 'Nomor telepon belum diisi' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="recipient_name">Nama Penerima</label>
                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            class="form-control"
                            value="{{ old('recipient_name', $user->name) }}"
                            maxlength="100"
                            required
                        >
                        @error('recipient_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="recipient_phone">Nomor Telepon</label>
                        <input
                            type="text"
                            id="recipient_phone"
                            name="recipient_phone"
                            inputmode="numeric"
                            pattern="[0-9]{1,12}"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)"
                            class="form-control"
                            value="{{ old('recipient_phone', $user->phone) }}"
                            maxlength="12"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                        @error('recipient_phone')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </section>

                {{-- METODE PEMBAYARAN --}}
                <section class="checkout-card">

                    <h2 class="section-heading">
                        <span class="material-symbols-outlined">payments</span>
                        Metode Pembayaran
                    </h2>

                    <p class="form-hint" style="margin-top:-10px; margin-bottom:16px;">
                        Pilih salah satu metode pembayaran untuk melanjutkan pesanan.
                    </p>

                    <div class="payment-options">

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="cod"
                                {{ $selectedMethod === 'cod' ? 'checked' : '' }}
                                required
                            >

                            <div class="payment-option-content">
                                <div class="payment-option-icon">
                                    <span class="material-symbols-outlined">handshake</span>
                                </div>

                                <strong>COD / Bayar saat bertemu</strong>

                                <p>
                                    Bertemu langsung dengan penjual, periksa barang,
                                    lalu lakukan pembayaran secara tunai.
                                </p>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="transfer"
                                {{ $selectedMethod === 'transfer' ? 'checked' : '' }}
                                required
                            >

                            <div class="payment-option-content">
                                <div class="payment-option-icon">
                                    <span class="material-symbols-outlined">account_balance</span>
                                </div>

                                <strong>Pembayaran Online</strong>

                                <p>
                                    Bayar secara online melalui metode pembayaran
                                    yang tersedia di Midtrans.
                                </p>
                            </div>
                        </label>

                    </div>

                    @error('payment_method')
                        <p class="field-error">{{ $message }}</p>
                    @enderror

                    {{-- FORM KHUSUS COD --}}
                    <div
                        id="codFields"
                        class="conditional-section"
                        {{ $selectedMethod === 'cod' ? '' : 'hidden' }}
                    >

                        <h3 class="conditional-title">
                            <span class="material-symbols-outlined" style="vertical-align:middle;color:var(--primary);">
                                location_on
                            </span>
                            Atur Lokasi dan Jadwal Pertemuan
                        </h3>

                        <div class="form-group">
                            <label for="meeting_location">Lokasi Pertemuan</label>

                            <textarea
                                id="meeting_location"
                                name="meeting_location"
                                class="form-control"
                                rows="3"
                                maxlength="1000"
                                placeholder="Contoh: Gerbang utama Universitas Jambi, Mendalo"
                                {{ $selectedMethod === 'cod' ? 'required' : '' }}
                            >{{ old('meeting_location') }}</textarea>

                            <p class="form-hint">
                                Masukkan lokasi yang jelas agar penjual mudah menemukan titik pertemuan.
                            </p>

                            @error('meeting_location')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="meeting_datetime">Tanggal dan Waktu Pertemuan</label>

                            <input
                                type="datetime-local"
                                id="meeting_datetime"
                                name="meeting_datetime"
                                class="form-control"
                                value="{{ old('meeting_datetime') }}"
                                min="{{ now()->format('Y-m-d\TH:i') }}"
                                {{ $selectedMethod === 'cod' ? 'required' : '' }}
                            >

                            <p class="form-hint">
                                Jadwal ini merupakan usulan dan masih menunggu persetujuan penjual.
                            </p>

                            @error('meeting_datetime')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="method-info">
                            <span class="material-symbols-outlined">info</span>
                            <p>
                                Setelah pesanan diajukan, penjual akan memeriksa lokasi
                                dan jadwal pertemuan. Kamu belum perlu membayar sekarang.
                                Pembayaran dilakukan secara tunai saat bertemu.
                            </p>
                        </div>

                    </div>

                    {{-- FORM KHUSUS PEMBAYARAN ONLINE --}}
                    <div
                        id="onlineFields"
                        class="conditional-section"
                        {{ $selectedMethod === 'transfer' ? '' : 'hidden' }}
                    >

                        <h3 class="conditional-title">
                            <span class="material-symbols-outlined" style="vertical-align:middle;color:var(--primary);">
                                local_shipping
                            </span>
                            Alamat Pengiriman
                        </h3>

                        <div class="form-group">
                            <label for="delivery_address">Alamat Lengkap</label>

                            <textarea
                                id="delivery_address"
                                name="delivery_address"
                                class="form-control"
                                rows="4"
                                maxlength="1000"
                                placeholder="Masukkan nama jalan, nomor rumah, kelurahan, kecamatan, dan kota"
                                {{ $selectedMethod === 'transfer' ? 'required' : '' }}
                            >{{ old('delivery_address', $user->address) }}</textarea>

                            <p class="form-hint">
                                Pastikan alamat lengkap agar barang dapat dikirim ke tujuan yang benar.
                            </p>

                            @error('delivery_address')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="method-info">
                            <span class="material-symbols-outlined">verified_user</span>
                            <p>
                                Pembayaran online akan diproses melalui Midtrans.
                                Kamu akan diarahkan ke proses pembayaran setelah
                                integrasi pembayaran diaktifkan.
                            </p>
                        </div>

                    </div>

                    {{-- CATATAN --}}
                    <div class="form-group" style="margin-top:20px;">
                        <label for="notes">Catatan untuk Penjual (Opsional)</label>

                        <textarea
                            id="notes"
                            name="notes"
                            class="form-control"
                            rows="3"
                            maxlength="2000"
                            placeholder="Tambahkan catatan jika diperlukan..."
                        >{{ old('notes') }}</textarea>
                    </div>

                </section>

                {{-- INFORMASI PRODUK --}}
                <section class="checkout-card">

                    <h2 class="section-heading">
                        <span class="material-symbols-outlined">shopping_bag</span>
                        Produk yang Dibeli
                    </h2>

                    <div class="product-box">

                        @if ($photo)
                            <img
                                src="{{ asset('storage/' . $photo->image_path) }}"
                                alt="{{ $product->title }}"
                                class="product-image"
                            >
                        @else
                            <div class="product-image product-placeholder">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                        @endif

                        <div>
                            <span class="product-badge">Pembelian Langsung</span>

                            <h3 class="product-name">{{ $product->title }}</h3>

                            <p class="product-meta">
                                {{ $product->category?->name ?? 'Tanpa kategori' }}
                            </p>

                            <p class="product-meta">
                                Kondisi: {{ $product->item_condition }}
                            </p>

                            <p class="product-price">
                                Rp {{ number_format($price, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                </section>

                {{-- INFORMASI PENJUAL --}}
                <section class="checkout-card">

                    <h2 class="section-heading">
                        <span class="material-symbols-outlined">store</span>
                        Informasi Penjual
                    </h2>

                    <div class="seller-box">

                        <div class="seller-avatar">
                            <span class="material-symbols-outlined">person</span>
                        </div>

                        <div>
                            <strong>
                                {{ $product->seller?->name ?? 'Penjual PinTa' }}
                            </strong>

                            <p>Lokasi: {{ $product->location }}</p>
                        </div>

                    </div>

                </section>

            </div>

            {{-- KOLOM KANAN --}}
            <aside>

                <section class="checkout-card">

                    <h2>Ringkasan Pembayaran</h2>

                    <div class="summary-row">
                        <span>Harga Produk</span>
                        <strong>Rp {{ number_format($price, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Biaya Layanan PinTa</span>
                        <strong>Rp {{ number_format($serviceFee, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <strong id="shippingSummary">Belum ditentukan</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total Sementara</span>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <div class="payment-info">
                        <strong>
                            <span class="material-symbols-outlined" style="vertical-align:middle;">
                                shield
                            </span>
                            Transaksi Aman di PinTa
                        </strong>

                        <p id="paymentSummaryText">
                            Pilih metode pembayaran untuk melihat informasi transaksi.
                        </p>
                    </div>

                    <button type="submit" class="checkout-button">
                        <span class="material-symbols-outlined">shopping_cart_checkout</span>
                        <span id="submitButtonText">Konfirmasi Pesanan</span>
                    </button>

                    <p class="checkout-note" id="checkoutNote">
                        Pastikan informasi pesanan sudah benar sebelum melanjutkan.
                    </p>

                </section>

            </aside>

        </div>

    </form>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} PinTa — Pindah Tangan Mahasiswa Jambi
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodInputs = document.querySelectorAll('input[name="payment_method"]');

    const codFields = document.getElementById('codFields');
    const onlineFields = document.getElementById('onlineFields');

    const meetingLocation = document.getElementById('meeting_location');
    const meetingDatetime = document.getElementById('meeting_datetime');
    const deliveryAddress = document.getElementById('delivery_address');

    const submitButtonText = document.getElementById('submitButtonText');
    const paymentSummaryText = document.getElementById('paymentSummaryText');
    const checkoutNote = document.getElementById('checkoutNote');

    function updatePaymentMethod() {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        const method = selected ? selected.value : null;

        const isCod = method === 'cod';
        const isOnline = method === 'transfer';

        codFields.hidden = !isCod;
        onlineFields.hidden = !isOnline;

        meetingLocation.required = isCod;
        meetingDatetime.required = isCod;
        deliveryAddress.required = isOnline;

        if (isCod) {
            submitButtonText.textContent = 'Ajukan Pesanan COD';

            paymentSummaryText.textContent =
                'Pembayaran dilakukan secara tunai saat bertemu setelah jadwal disetujui penjual.';

            checkoutNote.textContent =
                'Pengajuan COD akan dikirim kepada penjual untuk mendapatkan persetujuan.';
        } else if (isOnline) {
            submitButtonText.textContent = 'Lanjutkan Pembayaran Online';

            paymentSummaryText.textContent =
                'Pembayaran online akan diproses melalui Midtrans setelah pesanan dibuat.';

            checkoutNote.textContent =
                'Kamu akan melanjutkan ke proses pembayaran online setelah integrasi Midtrans tersedia.';
        } else {
            submitButtonText.textContent = 'Konfirmasi Pesanan';

            paymentSummaryText.textContent =
                'Pilih metode pembayaran untuk melihat informasi transaksi.';

            checkoutNote.textContent =
                'Pastikan informasi pesanan sudah benar sebelum melanjutkan.';
        }
    }

    methodInputs.forEach(function (input) {
        input.addEventListener('change', updatePaymentMethod);
    });

    updatePaymentMethod();
});
</script>

@if(!empty($snapToken))
    <script
        src="{{ config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.snap.pay(@json($snapToken), {
                onSuccess: function(result) {
                    window.location.href = "{{ route('orders.index') }}";
                },

                onPending: function(result) {
                    window.location.href = "{{ route('orders.index') }}";
                },

                onError: function(result) {
                    alert('Pembayaran gagal diproses. Silakan coba kembali.');
                },

                onClose: function() {
                    alert('Kamu menutup jendela pembayaran. Pesanan tetap tersimpan dan pembayaran dapat dilanjutkan kembali.');
                }
            });
        });
    </script>
@endif
</body>
</html>
