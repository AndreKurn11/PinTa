
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - PinTa</title>

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
    >

    @include('buyer.auctions.styles')

    {{-- CSS tambahan dari halaman --}}
    @stack('styles')
</head>

<body>

    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="PinTa - Beranda">
            <img src="{{ asset('images/pinta-logo.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo">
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
