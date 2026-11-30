<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PinTa</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    @include('buyer.auctions.styles')
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">PINTA</a>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('auction.mine.index') }}">Lelang Saya</a>
            <span>{{ auth()->user()->name }}</span>
        </nav>
    </header>
    <main class="container">@yield('content')</main>
</body>
</html>
