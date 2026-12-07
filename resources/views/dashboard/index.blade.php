<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinTa - Marketplace Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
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
            --shadow: 0 8px 28px rgba(47, 36, 28, .06);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { background: var(--page); color: var(--text); font-family: 'DM Sans', sans-serif; }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        .topbar {
            position: sticky; top: 0; z-index: 20; height: 76px;
            background: rgba(255,255,255,.88); backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--line);
        }
        .nav-inner {
            max-width: 1280px; height: 100%; margin: auto; padding: 0 28px;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .brand { display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            border-radius: 13px; background: var(--primary); color: white;
            font: 800 21px 'Plus Jakarta Sans'; box-shadow: 0 5px 12px #9a5b3d30;
        }
        .brand-name { font: 800 20px 'Plus Jakarta Sans'; letter-spacing: -.7px; }
        .brand-tag { margin-left: 5px; padding: 3px 7px; border-radius: 6px; background: var(--primary-soft); color: var(--primary); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .brand-sub { color: var(--muted); font-size: 11px; margin-top: 2px; }
        .location-pill { display: flex; align-items: center; gap: 7px; padding: 9px 12px; border: 1px solid var(--line); border-radius: 30px; background: #faf9f8; color: #625b55; font-size: 12px; white-space: nowrap; }
        .material-symbols-outlined { font-size: 20px; vertical-align: middle; }
        .search-wrap { flex: 1; max-width: 470px; position: relative; }
        .search-wrap .material-symbols-outlined { position: absolute; left: 14px; top: 11px; color: #938b84; }
        .search-wrap input { width: 100%; padding: 12px 16px 12px 43px; border: 1px solid transparent; border-radius: 30px; outline: none; background: #f2f0ee; color: var(--text); font-size: 13px; }
        .search-wrap input:focus { background: white; border-color: #cda995; box-shadow: 0 0 0 4px #9a5b3d12; }
        .nav-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .nav-link { font-size: 13px; font-weight: 600; color: #625b55; padding: 9px 8px; }
        .nav-link:hover { color: var(--primary); }
        .profile-dropdown { position: relative; }
        .profile-dropdown-btn {
            display: inline-flex; align-items: center; gap: 6px; padding: 9px 8px;
            border: 0; border-radius: 10px; background: transparent; color: var(--text);
            font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap;
        }
        .profile-dropdown-btn:hover { color: var(--primary); background: var(--primary-soft); }
        .profile-dropdown-btn .material-symbols-outlined { font-size: 20px; }
        .navbar-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #ddd;
            display: block;
            flex-shrink: 0;
        }
        .profile-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 10px); right: 0;
            width: 225px; padding: 7px; border: 1px solid var(--line); border-radius: 13px;
            background: white; box-shadow: 0 12px 30px rgba(0,0,0,.12); z-index: 100;
        }
        .profile-dropdown-menu.show { display: block; }
        .profile-dropdown-menu a {
            display: flex; align-items: center; gap: 10px; padding: 11px 12px;
            border-radius: 8px; color: #514a44; font-size: 12px; font-weight: 600;
        }
        .profile-dropdown-menu a:hover { background: var(--primary-soft); color: var(--primary); }
        .profile-dropdown-menu a .material-symbols-outlined { color: var(--primary); font-size: 19px; }
        .profile-dropdown-divider { height: 1px; margin: 5px 3px; background: var(--line); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 11px 17px; border: 0; border-radius: 30px; cursor: pointer; font-size: 13px; font-weight: 700; transition: .2s; }
        .btn-primary { color: white; background: var(--primary); box-shadow: 0 4px 12px #9a5b3d25; }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-outline { color: var(--primary); background: white; border: 1px solid #d9c1b4; }
        .btn-danger { color: #b42318; background: #fff1ef; padding: 9px 13px; }
        .user-name { font-size: 12px; color: var(--muted); white-space: nowrap; }
        .user-name strong { color: var(--text); }
        .logout-form { display: inline; }
        .page { max-width: 1280px; margin: auto; padding: 30px 28px 60px; }
        .alert-success { margin-bottom: 20px; padding: 13px 16px; border: 1px solid #b7dfc8; border-radius: 12px; background: #effaf3; color: #216b43; font-size: 13px; }
        .hero {
            position: relative; overflow: hidden; border-radius: 22px; padding: 42px;
            color: white; background: linear-gradient(118deg, #75432f 0%, #9a5b3d 58%, #b77b5d 100%);
            box-shadow: 0 12px 32px #75432f20;
        }
        .hero:after { content: ""; position: absolute; width: 360px; height: 360px; right: -80px; top: -170px; border: 1px solid #ffffff25; border-radius: 50%; box-shadow: 0 0 0 35px #ffffff0b, 0 0 0 75px #ffffff08; }
        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.4fr .8fr; align-items: center; gap: 35px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 7px; padding: 7px 11px; border: 1px solid #ffffff30; border-radius: 30px; background: #00000020; font-size: 11px; font-weight: 700; }
        .eyebrow .material-symbols-outlined { color: #b8f0c9; font-size: 16px; }
        .hero h1 { max-width: 660px; margin: 17px 0 13px; font: 800 clamp(28px, 3.6vw, 43px)/1.16 'Plus Jakarta Sans'; letter-spacing: -1.5px; }
        .hero p { max-width: 620px; color: #fff2ec; font-size: 14px; line-height: 1.8; }
        .hero-cta { display: flex; align-items: center; flex-wrap: wrap; gap: 11px; margin-top: 23px; }
        .hero .btn-light { color: var(--primary-dark); background: white; }
        .safe-note { display: inline-flex; align-items: center; gap: 7px; padding: 10px 13px; border: 1px solid #ffffff35; border-radius: 30px; background: #00000020; font-size: 11px; }
        .campus-card { padding: 20px; border: 1px solid #ffffff50; border-radius: 17px; background: white; color: var(--text); box-shadow: 0 12px 30px #43271930; }
        .campus-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid var(--line); }
        .campus-title { display: flex; align-items: center; gap: 10px; }
        .campus-icon { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 11px; color: var(--primary); background: var(--primary-soft); }
        .campus-title small { display: block; color: var(--muted); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .campus-title strong { display: block; margin-top: 3px; font-size: 13px; }
        .live { padding: 5px 9px; border-radius: 20px; color: var(--green); background: #eaf7ef; font-size: 10px; font-weight: 700; }
        .metrics { display: grid; grid-template-columns: repeat(3,1fr); gap: 8px; padding: 14px 0; text-align: center; }
        .metric { padding: 10px 4px; border-radius: 10px; background: #f7f5f3; }
        .metric strong { display: block; color: var(--primary); font: 800 20px 'Plus Jakarta Sans'; }
        .metric span { display: block; margin-top: 3px; color: var(--muted); font-size: 10px; }
        .campus-foot { color: var(--muted); text-align: center; font-size: 11px; line-height: 1.6; }
        .campus-card .campus-foot {
            color: #625b55;
            font-size: 12px;
            line-height: 1.7;
        }
        .section { margin-top: 32px; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 15px; margin-bottom: 15px; }
        .section-heading h2 { font: 800 19px 'Plus Jakarta Sans'; letter-spacing: -.4px; }
        .section-heading p { margin-top: 4px; color: var(--muted); font-size: 12px; }
        .text-link { color: var(--primary); font-size: 12px; font-weight: 700; }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        .category {
            display: flex; align-items: center; gap: 10px; min-width: 0;
            min-height: 76px; padding: 12px;
            border: 1px solid var(--line); border-radius: 15px;
            background: white; box-shadow: 0 4px 16px #30251c08;
            transition: .2s ease;
        }
        .category:hover {
            transform: translateY(-3px); border-color: #d7b9a9;
            box-shadow: 0 8px 20px #30251c10;
        }
        .category-icon {
            width: 40px; height: 40px; display: grid; place-items: center;
            flex-shrink: 0; border-radius: 12px;
            color: var(--primary); background: var(--primary-soft);
        }
        .category strong { display: block; font-size: 12px; line-height: 1.4; }
        .category small {
            display: block; margin-top: 4px; color: var(--muted);
            font-size: 10px; line-height: 1.4;
        }
        .catalog-layout {
            display: grid; grid-template-columns: 235px minmax(0,1fr);
            gap: 22px; align-items: start;
        }
        .filter-card, .product-card {
            border: 1px solid var(--line); border-radius: 16px;
            background: white; box-shadow: var(--shadow);
        }
        .filter-card { padding: 18px; }
        .filter-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
        }
        .filter-head h3 { font: 700 14px 'Plus Jakarta Sans'; }
        .reset {
            border: 0; background: none; color: var(--primary);
            font-size: 11px; font-weight: 700; cursor: pointer;
        }
        .filter-group { display: block; padding-top: 17px; }
        .filter-label {
            display: block; margin-bottom: 10px; color: var(--muted);
            font-size: 10px; font-weight: 700; letter-spacing: .7px;
            text-transform: uppercase;
        }
        .filter-option {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 2px; color: #5f5852; font-size: 12px;
            line-height: 1.4; cursor: pointer;
        }
        .filter-option input {
            width: 15px; height: 15px; flex-shrink: 0;
            margin: 0; accent-color: var(--primary);
        }
        .filter-divider { height: 1px; margin-top: 15px; background: var(--line); }
        .filter-submit { width: 100%; margin-top: 18px; }
        .tip-card {
            margin-top: 14px; padding: 13px; border-radius: 12px;
            background: #f5e9e2; color: #704630;
        }
        .tip-card strong { font-size: 12px; }
        .tip-card p { margin-top: 6px; font-size: 11px; line-height: 1.6; }
        .listing-head { display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 14px; }
        .listing-head h2 { font: 800 19px 'Plus Jakarta Sans'; }
        .listing-head p { margin-top: 4px; color: var(--muted); font-size: 12px; }
        .sort-select { padding: 9px 12px; border: 1px solid var(--line); border-radius: 10px; background: white; color: #625b55; font-size: 11px; }
        .product-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 15px; }
        .product-card {
            min-width: 0; overflow: hidden; display: flex; flex-direction: column;
            border-radius: 22px; transition: .2s; padding: 12px 12px 0;
        }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px #30251c12; }
        .product-image {
            position: relative; flex: 0 0 210px; width: 100%; height: 210px; min-height: 0;
            overflow: hidden; display: flex; align-items: center; justify-content: center;
            padding: 0; border-radius: 20px; background: #f1eeeb; color: #9a8d82; font-size: 12px;
        }
        .product-image img {
            display: block; width: 100%; height: 100%; max-width: 100%; max-height: 100%;
            object-fit: cover;
        }
        .product-image .material-symbols-outlined { font-size: 38px; }
        .product-tag {
            position: absolute; z-index: 2; top: 14px; left: 14px;
            padding: 7px 13px; border-radius: 30px; background: #fff8f1;
            color: #985b3b; font-size: 11px; font-weight: 700;
        }
        .product-tag.mode-barter { background: #f6eaff; color: #8519b4; }
        .product-tag.mode-auction { background: #fff2d6; color: #a66a12; }
        .favorite-mark {
            position: absolute; z-index: 2; top: 14px; right: 14px; width: 42px; height: 42px;
            display: grid; place-items: center; border-radius: 50%; background: rgba(255,255,255,.94);
            color: #777; font-size: 23px;
        }
        .product-info { flex: 1; min-width: 0; display: flex; flex-direction: column; padding: 16px 0 12px; }
        .product-location {
            display: flex; align-items: center; gap: 7px; min-width: 0; margin-bottom: 8px;
            overflow: hidden; color: #625b55; font-size: 12px; white-space: nowrap; text-overflow: ellipsis;
        }
        .product-location .material-symbols-outlined { flex: 0 0 auto; font-size: 17px; color: #80614f; }
        .product-info h3 {
            min-height: 26px; margin: 0 0 5px; display: -webkit-box; overflow: hidden;
            -webkit-box-orient: vertical; -webkit-line-clamp: 2; font-size: 15px; line-height: 1.4;
        }
        .product-description {
            min-height: 38px; margin: 0; color: #716a64; font-size: 12px; line-height: 1.5;
            display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2;
        }
        .product-footer {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            margin-top: auto; padding: 14px 0 14px; border-top: 1px solid var(--line);
        }
        .price-wrap { min-width: 0; }
        .price-label { display: block; margin-bottom: 2px; color: #77706a; font-size: 11px; }
        .price { margin: 0; color: var(--primary); font: 800 18px 'Plus Jakarta Sans'; white-space: nowrap; }
        .product-card .product-action {
            flex: 0 0 auto; border: 0; border-radius: 30px; padding: 10px 15px;
            color: #fff; background: #89563d; font-size: 12px; font-weight: 700;
            text-decoration: none; text-align: center; white-space: nowrap;
        }
        .product-card .product-action.mode-barter { background: #821eaa; }
        .product-card .product-action.mode-auction { background: #a66a12; }
        .product-card:has(.mode-auction) .price { color: #855912; }
        footer { margin-top: 40px; padding: 30px 20px; background: #302923; color: white; text-align: center; }
        footer p { margin-top: 7px; color: #c8beb6; font-size: 12px; }
        footer small { display: block; margin-top: 18px; color: #a99e95; font-size: 10px; }
        @media(max-width: 1050px) {
            .location-pill { display: none; }
            .category-grid { grid-template-columns: repeat(3,minmax(0,1fr)); }
            .product-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }
        @media(max-width: 760px) {
            .topbar { height: auto; }
            .nav-inner { padding: 13px 18px; flex-wrap: wrap; gap: 12px; }
            .brand { flex: 1; }
            .search-wrap { order: 3; flex-basis: 100%; max-width: none; }
            .nav-actions { gap: 5px; }
            .nav-link { padding: 7px 5px; font-size: 11px; }
            .user-name { display: none; }
            .page { padding: 20px 16px 45px; }
            .hero { padding: 27px 22px; border-radius: 17px; }
            .hero-grid { grid-template-columns: 1fr; gap: 24px; }
            .hero h1 { font-size: 30px; }
            .campus-card { max-width: 440px; }
            .category-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .catalog-layout { grid-template-columns: 1fr; }
            .filter-card { display: block; }
        }
        @media(max-width: 480px) {
            .brand-sub { display: none; }
            .brand-name { font-size: 18px; }
            .nav-actions { width: 100%; justify-content: space-between; }
            .nav-actions .btn { padding: 9px 12px; }
            .hero h1 { font-size: 26px; }
            .hero p { font-size: 12px; }
            .safe-note { font-size: 10px; }
            .category { padding: 11px 9px; gap: 8px; }
            .category-icon { width: 36px; height: 36px; }
            .category strong { font-size: 11px; }
            .category small { font-size: 9px; }
            .product-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .product-card { padding: 8px 8px 0; border-radius: 17px; }
            .product-image { flex-basis: 145px; height: 145px; border-radius: 15px; }
            .product-info { padding: 12px 0 8px; }
            .product-info h3 { font-size: 12px; }
            .product-description { font-size: 10px; min-height: 30px; }
            .product-footer { align-items: flex-start; flex-direction: column; gap: 9px; }
            .price { font-size: 15px; }
            .product-card .product-action { width: 100%; font-size: 11px; padding: 9px 5px; }
            .product-tag { top: 9px; left: 9px; font-size: 9px; padding: 6px 9px; }
            .favorite-mark { top: 9px; right: 9px; width: 34px; height: 34px; font-size: 19px; }
            .listing-head h2 { font-size: 16px; }
            .sort-select { max-width: 115px; }
        }

        /* ================================
        PINta CUSTOM PAGINATION
        ================================ */

        .catalog-pagination {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            margin-top: 30px;
            padding: 20px 0;
        }

        .pagination-info {
            color: #827b75;
            font-size: 12px;
            text-align: center;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .pagination-link,
        .pagination-number,
        .pagination-disabled,
        .pagination-current {
            min-width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
        }

        .pagination-link,
        .pagination-number {
            color: #625b55;
            background: #fff;
            border: 1px solid #ebe7e3;
        }

        .pagination-link {
            padding: 0 13px;
            gap: 5px;
        }

        .pagination-link:hover,
        .pagination-number:hover {
            color: var(--primary);
            border-color: #cda995;
            background: var(--primary-soft);
        }

        .pagination-current {
            color: #fff;
            background: var(--primary);
            border: 1px solid var(--primary);
        }

        .pagination-disabled {
            color: #c5bfba;
            background: #f1efed;
            border: 1px solid #ebe7e3;
            cursor: not-allowed;
        }

        .pagination-arrow {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            display: block;
        }

        @media (max-width: 480px) {
            .pagination-controls {
                gap: 5px;
            }

            .pagination-link,
            .pagination-number,
            .pagination-disabled,
            .pagination-current {
                min-width: 34px;
                height: 34px;
                font-size: 12px;
            }

            .pagination-link {
                padding: 0 9px;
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

    {{-- NAVBAR --}}
    <header class="topbar">
        <div class="nav-inner">
            <a href="{{ route('dashboard') }}" class="brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a>

            <div class="location-pill">
                <span class="material-symbols-outlined">location_on</span>
                <span>UNJA Mendalo, Jambi</span>
            </div>

            <form action="{{ route('dashboard') }}" method="GET" class="search-wrap">
                <span class="material-symbols-outlined">search</span>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari buku kuliah, laptop, perlengkapan kos..."
                >
            </form>

            <nav class="nav-actions">
                <a href="{{ route('dashboard') }}" class="nav-link">Beranda</a>
                <a href="#produk" class="nav-link">Katalog</a>

                @auth
                    @if (auth()->user()->hasRole('pembeli'))
<<<<<<< HEAD
<<<<<<< HEAD
                        <a href="#" class="nav-link">Pesanan Saya</a>

                        <a href="{{ route('auction.mine.index') }}"
                        class="nav-link">

                            Lelang Saya

                        </a>

=======
                        <a href="{{ route('orders.index') }}" class="nav-link">
                            Pesanan Saya
                        </a>
>>>>>>> refs/rewritten/main
=======
>>>>>>> 8a57ac3 (fitur: menambahkan fungsionalitas pengaturan akun dengan pembaruan profil dan unggah avatar)
                        @if (!auth()->user()->hasRole('penjual'))
                            <a href="{{ route('seller.register') }}" class="nav-link">Daftar Penjual</a>
                        @endif
                    @endif

                    @if (auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
                    @endif

                    @if (auth()->user()->hasRole('penjual'))
                        <a href="{{ route('seller.dashboard') }}" class="nav-link">Dashboard Penjual</a>
                    @endif

                    <div class="profile-dropdown">
                        <button type="button"
                                class="profile-dropdown-btn"
                                id="profileDropdownBtn"
                                aria-haspopup="true"
                                aria-expanded="false">
                            @if (Auth::user()->avatar_path)
                                <img
                                    src="{{ asset('storage/' . Auth::user()->avatar_path) }}"
                                    alt="Foto Profil"
                                    class="navbar-avatar"
                                >
                            @else
                                <span class="material-symbols-outlined">
                                    account_circle
                                </span>
                            @endif
                            <span>{{ auth()->user()->name }}</span>
                            <span class="material-symbols-outlined">expand_more</span>
                        </button>

                        <div class="profile-dropdown-menu" id="profileDropdownMenu">
                            <a href="{{ route('account.edit') }}">
                                <span class="material-symbols-outlined">manage_accounts</span>
                                Pengaturan Akun
                            </a>

                            @if (auth()->user()->hasRole('pembeli'))
                                <a href="{{ route('orders.index') }}">
                                    <span class="material-symbols-outlined">receipt_long</span>
                                    Pesanan Saya
                                </a>

                                <a href="{{ route('auction.mine.index') }}">
                                    <span class="material-symbols-outlined">gavel</span>
                                    Lelang Saya
                                </a>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        {{-- HERO --}}
        <section class="hero">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow">
                        <span class="material-symbols-outlined">verified</span>
                        Ekosistem Mahasiswa Terverifikasi
                    </div>
                    <h1>Pindah Tangan Lebih Berkah, Hemat Ongkos di Kota Jambi.</h1>
                    <p>Jual perlengkapan kos, temukan buku kuliah, barter kebutuhan semester, atau ikuti lelang bersama komunitas mahasiswa.</p>
                    <div class="hero-cta">
                        <a href="#produk" class="btn btn-light">Mulai Jelajahi <span class="material-symbols-outlined">arrow_forward</span></a>
                        <span class="safe-note"><span class="material-symbols-outlined">shield</span> Transaksi nyaman sesama mahasiswa</span>
                    </div>
                </div>
                <div class="campus-card">
                    <div class="campus-head">
                        <div class="campus-title">
                            <div class="campus-icon"><span class="material-symbols-outlined">school</span></div>
                            <div><small>Komunitas kampus</small><strong>Pasar Mahasiswa Jambi</strong></div>
                        </div>
                        <span class="live">● Marketplace</span>
                    </div>
                    <div class="metrics">
                        <div class="metric"><strong>Jual</strong><span>Barang bekas</span></div>
                        <div class="metric"><strong>Barter</strong><span>Tukar barang</span></div>
                        <div class="metric"><strong>Lelang</strong><span>Penawaran</span></div>
                    </div>
                    <p class="campus-foot">Satu tempat untuk jual beli, barter, dan lelang kebutuhan mahasiswa.</p>
                </div>
            </div>
        </section>

        
        {{-- KATEGORI PILIHAN --}}
        <section class="section">
            <div class="section-heading">
                <div>
                    <h2>Kategori Pilihan Mahasiswa</h2>
                    <p>Temukan barang yang kamu butuhkan lebih cepat.</p>
                </div>
                <a href="#produk" class="text-link">Lihat katalog →</a>
            </div>

            <div class="category-grid">

                <a href="{{ route('dashboard', ['category' => 'buku']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">menu_book</span>
                    </div>
                    <div>
                        <strong>Buku</strong>
                        <small>Diktat, modul, jurnal</small>
                    </div>
                </a>

                <a href="{{ route('dashboard', ['category' => 'elektronik']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">laptop_mac</span>
                    </div>
                    <div>
                        <strong>Elektronik</strong>
                        <small>Laptop, tablet, kalkulator</small>
                    </div>
                </a>

                <a href="{{ route('dashboard', ['category' => 'pakaian']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">checkroom</span>
                    </div>
                    <div>
                        <strong>Pakaian</strong>
                        <small>Kemeja, jaket, lainnya</small>
                    </div>
                </a>

                <a href="{{ route('dashboard', ['category' => 'sepatu']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">steps</span>
                    </div>
                    <div>
                        <strong>Sepatu</strong>
                        <small>Sneakers, sepatu formal</small>
                    </div>
                </a>

                <a href="{{ route('dashboard', ['category' => 'furnitur-kos']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">chair</span>
                    </div>
                    <div>
                        <strong>Furnitur Kos</strong>
                        <small>Meja, rak, perlengkapan</small>
                    </div>
                </a>

                <a href="{{ route('dashboard', ['category' => 'lainnya']) }}#produk"
                class="category">
                    <div class="category-icon">
                        <span class="material-symbols-outlined">category</span>
                    </div>
                    <div>
                        <strong>Lainnya</strong>
                        <small>Berbagai kebutuhan lainnya</small>
                    </div>
                </a>

            </div>
        </section>

        {{-- PRODUK --}}
        <section class="section" id="produk">
            <form action="{{ route('dashboard') }}" method="GET">
                <input type="hidden" name="q" value="{{ request('q') }}">

                <div class="catalog-layout">
                    {{-- FILTER PRODUK --}}
                    <aside>
                        <div class="filter-card">
                            <div class="filter-head">
                                <h3>Filter Pencarian</h3>
                                <a href="{{ route('dashboard') }}" class="reset">Reset</a>
                            </div>

                            @php
                                $selectedCategories = (array) request('category', []);
                                $selectedSaleModes = (array) request('sale_mode', []);
                            @endphp

                            {{-- FILTER KATEGORI --}}
                            <div class="filter-group">
                                <span class="filter-label">Kategori Produk</span>

                                @foreach ([
                                    'buku' => 'Buku',
                                    'elektronik' => 'Elektronik',
                                    'pakaian' => 'Pakaian',
                                    'sepatu' => 'Sepatu',
                                    'furnitur-kos' => 'Furnitur Kos',
                                    'lainnya' => 'Lainnya',
                                ] as $slug => $label)
                                    <label class="filter-option">
                                        <input
                                            type="checkbox"
                                            name="category[]"
                                            value="{{ $slug }}"
                                            @checked(in_array($slug, $selectedCategories))
                                        >
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="filter-divider"></div>

                            {{-- FILTER MODE TRANSAKSI --}}
                            <div class="filter-group">
                                <span class="filter-label">Mode Transaksi</span>

                                @foreach ([
                                    'direct' => 'Jual Beli',
                                    'barter' => 'Barter',
                                    'auction' => 'Lelang',
                                ] as $mode => $label)
                                    <label class="filter-option">
                                        <input
                                            type="checkbox"
                                            name="sale_mode[]"
                                            value="{{ $mode }}"
                                            @checked(in_array($mode, $selectedSaleModes))
                                        >
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <button type="submit" class="btn btn-primary filter-submit">
                                Terapkan Filter
                            </button>

                            <div class="tip-card">
                                <strong>Tips transaksi aman</strong>
                                <p>Periksa kondisi barang dan sepakati lokasi COD yang ramai sebelum bertransaksi.</p>
                            </div>
                        </div>
                    </aside>

                    {{-- DAFTAR PRODUK --}}
                    <div>
                        <div class="listing-head">
                            <div>
                                <h2>Produk Terbaru</h2>
                                <p>Barang pilihan dari komunitas PinTa.</p>
                            </div>

                            <select name="sort" class="sort-select" onchange="this.form.submit()">
                                <option value="latest" @selected(request('sort', 'latest') === 'latest')>
                                    Terbaru
                                </option>
                                <option value="cheapest" @selected(request('sort') === 'cheapest')>
                                    Harga terendah
                                </option>
                                <option value="expensive" @selected(request('sort') === 'expensive')>
                                    Harga tertinggi
                                </option>
                            </select>
                        </div>

                        <div class="product-grid">
                            @forelse ($products as $product)
                                @php
                                    $modeLabel = [
                                        'direct' => 'Jual Beli',
                                        'barter' => 'Barter',
                                        'auction' => 'Lelang',
                                    ][$product->sale_mode] ?? ucfirst($product->sale_mode);

                                    $actionLabel = [
                                        'direct' => 'Beli / Detail',
                                        'barter' => 'Ajukan Barter',
                                        'auction' => 'Ikuti Lelang',
                                    ][$product->sale_mode] ?? 'Lihat Detail';

                                    $displayPrice = $product->sale_mode === 'auction'
                                        ? $product->auction?->current_price
                                        : $product->price;
                                    
                                    $priceLabel = [
                                        'direct' => 'Harga',
                                        'barter' => 'Perkiraan Nilai',
                                        'auction' => 'Harga Saat Ini',
                                    ][$product->sale_mode] ?? 'Harga';
                                @endphp

                                <article class="product-card">
                                    <div class="product-image">
                                        @if ($product->primaryImage)
                                            <img
                                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                                alt="{{ $product->title }}">
                                        @else
                                            <div>
                                                <span class="material-symbols-outlined">inventory_2</span>
                                                <br>Foto Produk
                                            </div>
                                        @endif

                                        <span class="product-tag mode-{{ $product->sale_mode }}">{{ $modeLabel }}</span>
                                        {{-- <span class="favorite-mark" aria-hidden="true">
                                            <span class="material-symbols-outlined">favorite_border</span>
                                        </span> --}}
                                    </div>

                                    <div class="product-info">
                                        <div class="product-location">
                                            <span class="material-symbols-outlined">location_on</span>
                                            <span>{{ $product->location ?: 'Lokasi tidak dicantumkan' }}</span>
                                        </div>

                                        <h3>
                                            <a href="{{ route('products.show', $product->id) }}">
                                                {{ $product->title }}
                                            </a>
                                        </h3>
                                        <p class="product-description">{{ $product->description }}</p>

                                        <div class="product-footer">
                                            <div class="price-wrap">
                                                <span class="price-label">{{ $priceLabel }}</span>
                                                @if ($displayPrice !== null)
                                                    <p class="price">
                                                        Rp {{ number_format($displayPrice, 0, ',', '.') }}
                                                    </p>
                                                @else
                                                    <p class="price">
                                                        {{ $product->sale_mode === 'auction'
                                                            ? 'Belum tersedia'
                                                            : 'Barter' }}
                                                    </p>
                                                @endif
                                            </div>


                                            <a href="{{ route('products.show', $product->id) }}"
                                            class="product-action mode-{{ $product->sale_mode }}">
                                                {{ $actionLabel }}
                                            </a>

                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div style="grid-column:1/-1; text-align:center; padding:45px 20px;">
                                    <span class="material-symbols-outlined" style="font-size:45px; color:#b9aaa0;">inventory_2</span>
                                    <h3 style="margin-top:10px;">Produk Belum Ditemukan</h3>
                                    <p style="color:#827b75; margin-top:6px;">
                                        Coba ubah kata kunci atau filter pencarian.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        @if ($products->hasPages())
                            <div class="catalog-pagination">

                                <div class="pagination-info">
                                    Menampilkan
                                    <strong>{{ $products->firstItem() }}</strong>
                                    sampai
                                    <strong>{{ $products->lastItem() }}</strong>
                                    dari
                                    <strong>{{ $products->total() }}</strong>
                                    produk
                                </div>

                                <nav class="pagination-controls" aria-label="Navigasi halaman">

                                    {{-- Tombol sebelumnya --}}
                                    @if ($products->onFirstPage())
                                        <span class="pagination-disabled">
                                            <svg class="pagination-arrow" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m15 18-6-6 6-6"/>
                                            </svg>
                                            Sebelumnya
                                        </span>
                                    @else
                                        <a href="{{ $products->previousPageUrl() }}"
                                        class="pagination-link">
                                            <svg class="pagination-arrow" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m15 18-6-6 6-6"/>
                                            </svg>
                                            Sebelumnya
                                        </a>
                                    @endif

                                    {{-- Nomor halaman --}}
                                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)

                                        @if ($page == $products->currentPage())
                                            <span class="pagination-current">
                                                {{ $page }}
                                            </span>
                                        @else
                                            <a href="{{ $url }}" class="pagination-number">
                                                {{ $page }}
                                            </a>
                                        @endif

                                    @endforeach

                                    {{-- Tombol selanjutnya --}}
                                    @if ($products->hasMorePages())
                                        <a href="{{ $products->nextPageUrl() }}"
                                        class="pagination-link">
                                            Selanjutnya
                                            <svg class="pagination-arrow" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m9 18 6-6-6-6"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="pagination-disabled">
                                            Selanjutnya
                                            <svg class="pagination-arrow" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m9 18 6-6-6-6"/>
                                            </svg>
                                        </span>
                                    @endif

                                </nav>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </section>

    </main>

    <footer>
        <h3>PinTa Marketplace</h3>
        <p>Pindah Tangan Mahasiswa — ruang jual beli, barter, dan lelang kebutuhan mahasiswa.</p>
        <small>&copy; {{ date('Y') }} PinTa. All Rights Reserved.</small>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('profileDropdownBtn');
            const menu = document.getElementById('profileDropdownMenu');

            if (!button || !menu) return;

            button.addEventListener('click', function (event) {
                event.stopPropagation();
                const isOpen = menu.classList.toggle('show');
                button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target) && !button.contains(event.target)) {
                    menu.classList.remove('show');
                    button.setAttribute('aria-expanded', 'false');
                }
            });
        });
    </script>
</body>
</html>
