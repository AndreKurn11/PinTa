<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serah Terima Barter - PinTa</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f7f6f4;color:#292521;font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.topbar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 5%;background:#fff;border-bottom:1px solid #ebe7e3}.brand{font:800 22px 'Plus Jakarta Sans',sans-serif;color:#9a5b3d}.topbar a:not(.brand){font-size:13px;color:#827b75}.page{max-width:1160px;margin:28px auto;padding:0 20px 40px}
    .pinta-brand{display:flex;align-items:center;text-decoration:none}
.pinta-brand .pinta-logo{height:58px;width:auto;max-width:112px;object-fit:contain}
@media(max-width:600px){.pinta-brand .pinta-logo{height:48px;max-width:92px}}


header.topbar,header.admin-topbar,header.seller-navbar,header.checkout-header,header.header{
    background-color:rgba(255,253,250,.97);
    border-bottom-color:#e9e3d9;
    box-shadow:0 5px 20px rgba(61,38,0,.045);
}
header.topbar a:hover,header.admin-topbar a:hover,header.seller-navbar a:hover,header.checkout-header a:hover,header.header a:hover{
    color:#648575;
}

</style>
    @include('barter.handover-styles')
</head>
<body>
<header class="topbar"><a href="{{ route('dashboard') }}" class="brand pinta-brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo"></a><a href="{{ route('barter.offers.index') }}">Penawaran Saya</a></header>
<main class="page">
    @include('barter.handover-content')
</main>
</body>
</html>
