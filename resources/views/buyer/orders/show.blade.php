<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Pesanan - PinTa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
    <style>
        :root{--primary:#9a5b3d;--primary-dark:#75432f;--soft:#f5e9e2;--page:#f7f6f4;--text:#292521;--muted:#827b75;--line:#ebe7e3;--shadow:0 8px 28px rgba(47,36,28,.06)}
        *{box-sizing:border-box;margin:0;padding:0}
        body{background:var(--page);color:var(--text);font-family:'DM Sans',sans-serif}
        a{text-decoration:none;color:inherit}
        .material-symbols-outlined{font-size:20px;vertical-align:middle}
        .topbar{height:72px;background:#fff;border-bottom:1px solid var(--line)}
        .nav{max-width:1000px;height:100%;margin:auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between}
        .brand{font:800 20px 'Plus Jakarta Sans';color:var(--primary)}
        .nav a:last-child{font-size:13px;font-weight:700;color:var(--primary)}
        main{max-width:900px;margin:35px auto;padding:0 22px 60px}
        .breadcrumb{font-size:12px;color:var(--muted);margin-bottom:20px}
        .breadcrumb a{color:var(--primary)}
        h1{font:800 25px 'Plus Jakarta Sans';margin-bottom:7px}
        .subtitle{font-size:13px;color:var(--muted);margin-bottom:22px}
        .card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:16px}
        .card-head{padding:17px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
        .code{font-size:13px;font-weight:700;overflow-wrap:anywhere}
        .muted{font-size:11px;color:var(--muted);margin-top:5px}
        .status{font-size:11px;font-weight:700;padding:8px 12px;border-radius:20px;background:#fff3dc;color:#a66a12}
        .body{padding:20px;display:flex;align-items:center;gap:16px}
        .image{width:105px;height:105px;flex-shrink:0;border-radius:12px;background:#f2f0ee;overflow:hidden;display:grid;place-items:center;color:var(--muted)}
        .image img{width:100%;height:100%;object-fit:cover}
        .product{flex:1;min-width:0}
        .product h2{font:700 17px 'Plus Jakarta Sans';overflow-wrap:anywhere}
        .product p{font-size:12px;color:var(--muted);margin-top:7px}
        .type{display:inline-block;margin-bottom:8px;padding:5px 9px;border-radius:20px;background:var(--soft);color:var(--primary);font-size:10px;font-weight:700}
        .rows{padding:5px 20px 18px}
        .row{display:flex;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid #f0eeeb;font-size:12px}
        .row:last-child{border-bottom:0}
        .row span{color:var(--muted)}
        .row strong{text-align:right;overflow-wrap:anywhere}
        .total{font-size:16px;color:var(--primary)}
        .actions{display:flex;gap:10px;flex-wrap:wrap;padding:0 20px 20px}
        .btn{min-height:42px;padding:0 16px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:12px;font-weight:700;border:1px solid var(--line);background:#fff;color:var(--text);cursor:pointer}
        .btn-primary{background:var(--primary);color:#fff;border-color:var(--primary)}
        .btn-primary:hover{background:var(--primary-dark)}
        .btn:disabled{opacity:.6;cursor:wait}
        .notice{margin:0 20px 18px;padding:13px;border-radius:10px;background:#fff8e9;color:#8b641f;font-size:12px;line-height:1.6}
        .success{background:#eaf7ef;color:#287a55}
        @media(max-width:600px){main{margin-top:24px;padding:0 14px 40px}.body{align-items:flex-start;flex-wrap:wrap}.image{width:82px;height:82px}.product{width:calc(100% - 100px)}.row{align-items:flex-start}.actions .btn{width:100%}}
    .brand .pinta-logo-tp{height:58px;width:auto;max-width:120px;object-fit:contain;vertical-align:middle}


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
<header class="topbar">
    <div class="nav">
        <a href="{{ route('dashboard') }}" class="brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a>
        <a href="{{ route('orders.index') }}">Kembali ke Pesanan Saya</a>
    </div>
</header>

<main>
    <div class="breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> / <a href="{{ route('orders.index') }}">Pesanan Saya</a> / Detail</div>
    <h1>Detail Pesanan</h1>
    <p class="subtitle">Periksa informasi produk dan status transaksi kamu.</p>

    @if (session('error'))
        <div class="notice">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @php
        $product = $order->listing;
        $payment = $order->latestPayment;
        $statusLabels = [
            'awaiting_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'shipped' => 'Sedang Dikirim',
            'delivered' => 'Sudah Diterima',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'disputed' => 'Dalam Sengketa',
        ];
        $paymentLabels = ['transfer' => 'Pembayaran Online', 'cod' => 'COD / Bayar saat bertemu'];
    @endphp

    <section class="card">
        <div class="card-head">
            <div>
                <div class="code">{{ $order->order_code }}</div>
                <div class="muted">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <span class="status">{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
        </div>

        <div class="body">
            <div class="image">
                @if ($product?->primaryImage?->image_path)
                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->title }}">
                @else
                    <span class="material-symbols-outlined">inventory_2</span>
                @endif
            </div>
            <div class="product">
                <span class="type">{{ $order->order_type === 'direct' ? 'Pembelian Langsung' : ucfirst($order->order_type) }}</span>
                <h2>{{ $product?->title ?? 'Produk tidak tersedia' }}</h2>
                <p>Penjual: {{ $order->seller?->name ?? 'Tidak tersedia' }}</p>
            </div>
        </div>

        <div class="rows">
            <div class="row"><span>Metode pembayaran</span><strong>{{ $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method) }}</strong></div>
            <div class="row"><span>Harga produk</span><strong>Rp {{ number_format((float)$order->item_amount, 0, ',', '.') }}</strong></div>
            <div class="row"><span>Biaya layanan</span><strong>Rp {{ number_format((float)$order->platform_fee_amount, 0, ',', '.') }}</strong></div>
            <div class="row"><span>Total pesanan</span><strong class="total">Rp {{ number_format((float)$order->total_amount, 0, ',', '.') }}</strong></div>
            @if ($order->payment_method === 'transfer')
                <div class="row"><span>Status pembayaran</span><strong>{{ ucfirst(str_replace('_', ' ', $payment?->status ?? 'Belum dibuat')) }}</strong></div>
            @endif
            @if ($order->recipient_name)
                <div class="row"><span>Penerima</span><strong>{{ $order->recipient_name }}</strong></div>
            @endif
            @if ($order->recipient_phone)
                <div class="row"><span>Nomor telepon</span><strong>{{ $order->recipient_phone }}</strong></div>
            @endif
            @if ($order->delivery_address)
                <div class="row"><span>Alamat pengiriman</span><strong>{{ $order->delivery_address }}</strong></div>
            @endif
            @if ($order->meeting_location)
                <div class="row"><span>Lokasi pertemuan</span><strong>{{ $order->meeting_location }}</strong></div>
            @endif
            @if ($order->meeting_datetime)
                <div class="row"><span>Jadwal pertemuan</span><strong>{{ $order->meeting_datetime->format('d M Y, H:i') }}</strong></div>
            @endif
        </div>

        @if ($order->order_type === 'direct' && $order->payment_method === 'transfer' && $order->status === 'awaiting_payment')
            <div class="notice">Pesanan ini belum dibayar. Klik tombol di bawah untuk membuka kembali pembayaran Midtrans.</div>
            <div class="actions">
                <button type="button" class="btn btn-primary" id="pay-direct-button" onclick="payDirect({{ $order->id }}, this)">
                    <span class="material-symbols-outlined">payments</span>
                    Bayar Sekarang
                </button>
                <a class="btn" href="{{ route('orders.index') }}">Kembali</a>
            </div>
        @else
            <div class="actions">
                <a class="btn" href="{{ route('orders.index') }}">Kembali ke Pesanan Saya</a>
            </div>
        @endif
    </section>
</main>

@if ($order->order_type === 'direct' && $order->payment_method === 'transfer' && $order->status === 'awaiting_payment')
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
async function payDirect(orderId, button) {
    if (!window.snap) {
        alert('Midtrans Snap belum berhasil dimuat. Periksa Client Key dan koneksi.');
        return;
    }

    const original = button.innerHTML;
    button.disabled = true;
    button.innerHTML = 'Menyiapkan pembayaran...';

    try {
        // Gunakan URL relatif agar request selalu menuju origin halaman saat ini.
        // Ini menghindari fetch ke localhost/http ketika aplikasi dibuka melalui HTTPS Ngrok.
        const paymentUrl = @json(route('orders.direct.payment', $order->id, false));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            throw new Error('Token keamanan halaman tidak ditemukan. Muat ulang halaman.');
        }

        const response = await fetch(paymentUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({})
        });

        // Baca sebagai teks lebih dulu agar respons HTML (misalnya halaman error/login)
        // tidak memunculkan error JSON yang membingungkan.
        const responseText = await response.text();
        let data = {};

        try {
            data = responseText ? JSON.parse(responseText) : {};
        } catch (_) {
            console.error('Respons endpoint pembayaran bukan JSON:', responseText);
            throw new Error(
                `Server mengirim respons yang tidak valid (HTTP ${response.status}). Periksa login, CSRF, dan log Laravel.`
            );
        }

        if (!response.ok || !data.snap_token) {
            throw new Error(
                data.message || `Gagal menyiapkan pembayaran (HTTP ${response.status}).`
            );
        }

        button.disabled = false;
        button.innerHTML = original;

        window.snap.pay(data.snap_token, {
            onSuccess: () => window.location.reload(),
            onPending: () => window.location.reload(),
            onError: (result) => {
                console.error('Midtrans error:', result);
                alert('Pembayaran gagal. Silakan coba kembali.');
            },
            onClose: () => console.log('Popup pembayaran ditutup.')
        });
    } catch (error) {
        console.error(error);
        alert(error.message || 'Terjadi kesalahan saat menyiapkan pembayaran.');
        button.disabled = false;
        button.innerHTML = original;
    }
}
</script>
@endif
</body>
</html>
