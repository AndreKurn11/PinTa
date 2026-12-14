
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">

    <title>@yield('title') - PinTa</title>

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
    >

    @include('buyer.auctions.styles')

    {{-- CSS tambahan dari halaman --}}
    @stack('styles')
<style>
.pinta-brand-copy{display:flex;flex-direction:column;justify-content:center;gap:2px;min-width:0;line-height:1.15;text-align:left}
.pinta-brand-copy strong{font-size:20px;font-weight:800;letter-spacing:-.4px;color:inherit}
.pinta-brand-copy small{font-size:10px;font-weight:600;letter-spacing:.35px;opacity:.72;color:inherit;white-space:nowrap}
.brand:has(.pinta-brand-copy),.seller-brand:has(.pinta-brand-copy){display:flex;align-items:center;gap:10px;text-decoration:none}
.brand:has(.auth-logo){display:flex;align-items:center;gap:12px;text-decoration:none}
@media(max-width:680px){.pinta-brand-copy strong{font-size:17px}.pinta-brand-copy small{font-size:9px}}
</style></head>

<body>

    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="PinTa - Beranda">
            <img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span>
        </a>

        <nav class="nav">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('auction.mine.index') }}">Lelang Saya</a>
            <span>{{ auth()->user()->name }}</span>
        </nav>
    </header>

    <main class="container">

        @if(session('auction_success'))
            <p class="auction-success" role="status">
                {{ session('auction_success') }}
            </p>
        @endif

        @yield('content')

        <p
            id="auction-poll-status"
            class="muted"
            role="status"
        ></p>

    </main>

    {{-- Sistem polling lelang --}}
    @include('buyer.auctions.polling')

    {{-- JavaScript tambahan dari halaman --}}
    @stack('scripts')

</body>
</html>
