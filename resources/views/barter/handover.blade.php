<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <title>Serah Terima Barter - PinTa</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f7f6f4;color:#292521;font-family:'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.topbar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 5%;background:#fff;border-bottom:1px solid #ebe7e3}.brand{font:800 22px 'Plus Jakarta Sans',sans-serif;color:#9a5b3d}.topbar a:not(.brand){font-size:13px;color:#827b75}.page{max-width:1160px;margin:28px auto;padding:0 20px 40px}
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
    @include('barter.handover-styles')
</head>
<body>
<header class="topbar"><a href="{{ route('dashboard') }}" class="brand pinta-brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a><a href="{{ route('barter.offers.index') }}">Penawaran Saya</a></header>
<main class="page">
    @include('barter.handover-content')
</main>
</body>
</html>
