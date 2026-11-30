
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
            --surface: #fff;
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
            gap: 15px;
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

        .back-link:hover {
            color: var(--primary);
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
            color: #287a55;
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
            cursor: not-allowed;
            opacity: .65;
        }

        .checkout-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            margin-top: 12px;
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
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <header class="header">
        <a href="{{ route('products.show', $product->id) }}"
           class="back-link">
            ← Kembali ke Produk
        </a>

        <a href="{{ route('dashboard') }}" class="brand">
            PINTA
        </a>
    </header>


    <main class="checkout-wrap">
      @if ($errors->any())
          <div style="background:#fff0f0; color:#b42318;
                      padding:15px; border-radius:10px;
                      margin-bottom:20px; font-size:13px;">

              <strong>Periksa kembali data checkout:</strong>

              <ul style="margin:8px 0 0 20px;">
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>

          </div>
      @endif

        <p class="breadcrumb">
            Beranda / Detail Produk / Checkout
        </p>

        <h1 class="page-title">Checkout Pembelian</h1>

        <p class="page-subtitle">
            Periksa detail produk dan lengkapi informasi pengiriman sebelum melakukan pembayaran.
        </p>


        @php
            $photo = $product->primaryImage ?? $product->images->first();

            $price = (float) $product->price;

            // Biaya layanan sementara 0%.
            $serviceFee = 0;

            // Ongkos kirim belum ditentukan.
            $shippingFee = 0;

            $total = $price + $serviceFee + $shippingFee;
        @endphp

        <form action="{{ route('direct.checkout.store', $product->id) }}"
          method="POST">

        @csrf

          <div class="checkout-grid">

              {{-- KOLOM KIRI --}}
              <div>

                  {{-- INFORMASI PENERIMA --}}
                  <section class="checkout-card">

                      <h2 class="section-heading">
                          <span class="material-symbols-outlined">
                              location_on
                          </span>

                          Informasi Penerima
                      </h2>

                      <div class="buyer-info">
                          <strong>{{ $user->name }}</strong>

                          <p>{{ $user->email }}</p>

                          <p>
                              {{ $user->phone ?: 'Nomor telepon belum diisi' }}
                          </p>
                      </div>

                      <div class="form-group">
                          <label for="recipient_name">
                              Nama Penerima
                          </label>

                          <input
                              type="text"
                              id="recipient_name"
                              name="recipient_name"
                              class="form-control"
                              value="{{ old('recipient_name', $user->name) }}"
                              maxlength="100"
                          >
                      </div>

                      <div class="form-group">
                          <label for="recipient_phone">
                              Nomor Telepon
                          </label>

                          <input
                              type="tel"
                              id="recipient_phone"
                              name="recipient_phone"
                              class="form-control"
                              value="{{ old('recipient_phone', $user->phone) }}"
                              maxlength="20"
                              placeholder="Contoh: 081234567890"
                          >
                      </div>

                      <div class="form-group">
                          <label for="delivery_address">
                              Alamat Pengiriman
                          </label>

                          <textarea
                              id="delivery_address"
                              class="form-control"
                              rows="4"
                              maxlength="1000"
                              placeholder="Masukkan alamat lengkap penerima"
                              name="delivery_address"
                          >{{ old('delivery_address', $user->address) }}</textarea>

                          <p class="form-hint">
                              Pastikan alamat lengkap dan mudah ditemukan oleh kurir.
                          </p>
                      </div>

                      <div class="form-group">
                          <label for="notes">
                              Catatan untuk Penjual (Opsional)
                          </label>

                          <textarea
                              id="notes"
                              name="notes"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Contoh: Mohon dikemas dengan aman."
                          >{{ old('notes') }}</textarea>
                      </div>

                  </section>


                  {{-- INFORMASI PRODUK --}}
                  <section class="checkout-card">

                      <h2 class="section-heading">
                          <span class="material-symbols-outlined">
                              shopping_bag
                          </span>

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
                                  <span class="material-symbols-outlined">
                                      image
                                  </span>
                              </div>

                          @endif

                          <div>
                              <span class="product-badge">
                                  Pembelian Langsung
                              </span>

                              <h3 class="product-name">
                                  {{ $product->title }}
                              </h3>

                              <p class="product-meta">
                                  {{ $product->category?->name ?? 'Tanpa kategori' }}
                              </p>

                              <p class="product-meta">
                                  Kondisi:
                                  {{ $product->item_condition }}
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
                          <span class="material-symbols-outlined">
                              store
                          </span>

                          Informasi Penjual
                      </h2>

                      <div class="seller-box">

                          <div class="seller-avatar">
                              <span class="material-symbols-outlined">
                                  person
                              </span>
                          </div>

                          <div>
                              <strong>
                                  {{ $product->seller?->name ?? 'Penjual PinTa' }}
                              </strong>

                              <p>
                                  Lokasi:
                                  {{ $product->location }}
                              </p>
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

                          <strong>
                              Rp {{ number_format($price, 0, ',', '.') }}
                          </strong>
                      </div>

                      <div class="summary-row">
                          <span>Biaya Layanan PinTa</span>

                          <strong>
                              Rp {{ number_format($serviceFee, 0, ',', '.') }}
                          </strong>
                      </div>

                      <div class="summary-row">
                          <span>Ongkos Kirim</span>

                          <strong>
                              Belum ditentukan
                          </strong>
                      </div>

                      <div class="summary-total">
                          <span>Total Sementara</span>

                          <strong>
                              Rp {{ number_format($total, 0, ',', '.') }}
                          </strong>
                      </div>

                      <div class="payment-info">

                          <strong>
                              <span class="material-symbols-outlined">
                                  verified_user
                              </span>

                              Pembayaran Aman dengan Midtrans
                          </strong>

                          <p>
                              Pembayaran akan diproses melalui
                              Midtrans setelah pesanan dikonfirmasi.
                          </p>

                      </div>

                      <button type="submit" class="checkout-button"
                              style="cursor:pointer; opacity:1;">

                          <span class="material-symbols-outlined">
                              shopping_cart_checkout
                          </span>

                          Konfirmasi Pesanan

                      </button>

                      <p class="checkout-note">
                          Tombol pembayaran akan diaktifkan setelah
                          proses penyimpanan pesanan dan integrasi
                          Midtrans selesai.
                      </p>

                  </section>

              </aside>

          </div>

        </form>

    </main>


    <footer class="footer">
        &copy; {{ date('Y') }} PinTa — Pindah Tangan Mahasiswa Jambi
    </footer>

</body>
</html>
