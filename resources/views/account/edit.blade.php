
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <title>Pengaturan Akun - PinTa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <style>
        :root {
            --primary: #8f563b;
            --primary-dark: #74432f;
            --primary-soft: #f3e6de;
            --surface: #ffffff;
            --page: #f5f4f2;
            --text: #292521;
            --muted: #817971;
            --line: #e9e4df;
            --green: #216b43;
            --danger: #a12622;
            --shadow: 0 8px 28px rgba(47,36,28,.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--page);
            color: var(--text);
            font-family: Inter, sans-serif;
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, textarea {
            font: inherit;
        }

        .material-symbols-outlined {
            font-size: 20px;
            vertical-align: middle;
        }

        /* NAVBAR */

        .topbar {
            height: 72px;
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255,255,255,.88);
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
            border-radius: 13px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-sub {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            border: 1px solid var(--line);
            border-radius: 30px;
            background: white;
            font-weight: 600;
            color: #625b55;
            transition: .2s;
        }

        .back-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        /* PAGE */

        .breadcrumb {
            max-width: 1280px;
            margin: auto;
            padding: 25px 28px 10px;
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb span {
            margin: 0 8px;
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .workspace {
            max-width: 1280px;
            margin: auto;
            padding: 15px 28px 60px;
            display: grid;
            grid-template-columns: 280px minmax(0,1fr);
            gap: 28px;
            align-items: start;
        }

        /* SIDEBAR */

        .sidebar {
            display: grid;
            gap: 17px;
        }

        .page-heading {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.7px;
            padding: 5px 2px;
        }

        .profile-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 17px;
            padding: 25px 18px;
            text-align: center;
            box-shadow: var(--shadow);
        }

        .avatar {
            width: 82px;
            height: 82px;
            margin: 0 auto 13px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 29px;
            font-weight: 800;
            border: 3px solid white;
            box-shadow: 0 0 0 1px var(--line);
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            font-size: 17px;
            font-weight: 800;
        }

        .profile-email {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 13px;
            padding: 6px 11px;
            border-radius: 30px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
        }

        .profile-status {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            margin-top: 18px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 11px;
        }

        .profile-status strong {
            color: var(--text);
        }

        .side-menu {
            background: white;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 9px;
            box-shadow: var(--shadow);
        }

        .side-menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px;
            border-radius: 10px;
            color: #625b55;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .side-menu a:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .side-menu a.active {
            background: var(--primary);
            color: white;
        }

        .side-menu a .material-symbols-outlined {
            font-size: 19px;
        }

        .security-card {
            padding: 15px;
            border: 1px solid #e3cec1;
            background: #f7f1ed;
            border-radius: 13px;
            color: #69432f;
            line-height: 1.7;
            font-size: 11px;
        }

        .security-card strong {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            font-size: 12px;
        }

        /* MAIN CONTENT */

        .main-content {
            min-width: 0;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
            line-height: 1.6;
        }

        .verified-badge {
            padding: 7px 11px;
            border-radius: 30px;
            background: #edf6ef;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .form-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .card-intro {
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
        }

        .card-intro h3 {
            font-size: 14px;
            font-weight: 750;
        }

        .card-intro p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 190px minmax(0,1fr);
            gap: 20px;
            align-items: start;
            padding: 19px 22px;
            border-bottom: 1px solid var(--line);
        }

        .form-row:last-child {
            border-bottom: none;
        }

        .field-label {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 11px;
            font-size: 12px;
            font-weight: 700;
        }

        .field-label .material-symbols-outlined {
            color: #92877e;
            font-size: 19px;
        }

        .field-control {
            min-width: 0;
        }

        .field-control input,
        .field-control textarea {
            width: 100%;
            border: 1px solid transparent;
            background: #f5f4f2;
            color: var(--text);
            border-radius: 9px;
            padding: 12px 14px;
            outline: none;
            font-size: 12px;
            transition: .2s;
        }

        .field-control textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.7;
        }

        .field-control input:focus,
        .field-control textarea:focus {
            background: white;
            border-color: #cda995;
            box-shadow: 0 0 0 4px #9a5b3d12;
        }

        .field-control input::placeholder,
        .field-control textarea::placeholder {
            color: #aaa29b;
        }

        .field-hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .field-error {
            color: var(--danger);
            font-size: 11px;
            margin-top: 7px;
        }

        .input-error {
            border-color: #d98a83 !important;
            background: #fffafa !important;
        }

        .required {
            color: var(--danger);
        }

        .optional {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        /* PHONE INPUT */

        .phone-wrap {
            display: flex;
            gap: 9px;
        }

        .phone-prefix {
            min-width: 65px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #f8f7f5;
            color: #625b55;
            font-weight: 700;
            font-size: 12px;
        }

        /* BUTTONS */

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 17px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 21px;
            border-radius: 30px;
            border: 1px solid var(--line);
            background: white;
            color: var(--text);
            font-weight: 650;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #f0eeeb;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: white;
        }

        /* ALERT */

        .alert {
            padding: 14px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            color: #216b43;
            background: #edf7ef;
            border: 1px solid #cde6d2;
        }

        .alert-danger {
            color: var(--danger);
            background: #fff0ee;
            border: 1px solid #f0ceca;
        }

        .alert ul {
            padding-left: 18px;
            margin-top: 5px;
        }

        .account-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 16px;
            margin-top: 18px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: white;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .account-note .material-symbols-outlined {
            color: var(--primary);
        }

        .footer {
            padding: 23px;
            text-align: center;
            border-top: 1px solid var(--line);
            background: white;
            color: var(--muted);
            font-size: 10px;
        }

          /* FOTO PROFIL PREVIEW */

          .avatar-preview {
              width: 90px;
              height: 90px;
              border-radius: 50%;
              overflow: hidden;
              background: #f3e6de;
              color: #8f563b;
              border: 3px solid white;
              box-shadow: 0 0 0 1px #e9e4df;
              display: flex;
              align-items: center;
              justify-content: center;
              font-size: 32px;
              font-weight: 800;
              flex-shrink: 0;
          }

          .avatar-preview img {
              width: 100%;
              height: 100%;
              object-fit: cover;
          }

          .avatar-preview span {
              font-size: 32px;
          }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .workspace {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .sidebar {
                grid-template-columns: 1fr;
            }

            .page-heading {
                font-size: 20px;
            }

            .side-menu {
                display: none;
            }

            .security-card {
                display: none;
            }

            .profile-card {
                padding: 16px;
                text-align: left;
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .avatar {
                width: 62px;
                height: 62px;
                flex-shrink: 0;
                margin: 0;
            }

            .profile-info {
                min-width: 0;
            }

            .profile-badge {
                margin-top: 7px;
            }

            .profile-status {
                display: none;
            }
        }

        @media(max-width: 600px) {
            .topbar {
                height: 62px;
            }

            .nav-inner {
                padding: 0 16px;
            }

            .brand-mark {
                width: 36px;
                height: 36px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-sub {
                font-size: 9px;
            }

            .back-link {
                padding: 8px 11px;
                font-size: 10px;
            }

            .breadcrumb {
                padding: 19px 17px 5px;
            }

            .workspace {
                padding: 12px 16px 40px;
                gap: 17px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .section-heading h2 {
                font-size: 19px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .verified-badge {
                display: none;
            }

            .card-intro {
                padding: 17px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 9px;
                padding: 15px 17px;
            }

            .field-label {
                padding-top: 0;
            }

            .field-control input,
            .field-control textarea {
                padding: 12px;
            }

            .form-actions {
                display: grid;
                grid-template-columns: 1fr 1.5fr;
            }

            .btn {
                padding: 12px 10px;
                font-size: 11px;
            }

            .account-note {
                padding: 13px;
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

    <!-- NAVBAR -->
    <header class="topbar">
        <div class="nav-inner">

            <a href="{{ route('dashboard') }}" class="brand" aria-label="PinTa - Beranda"><img src="{{ asset('images/pinta-logo-tp.png') }}" alt="PinTa - Pindah Tangan" class="pinta-logo-tp"><span class="pinta-brand-copy"><strong>PinTa</strong><small>Pindah Tangan Mahasiswa</small></span></a>

            <a href="{{ route('dashboard') }}" class="back-link">
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali
            </a>

        </div>
    </header>


    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <strong>Pengaturan Akun</strong>
    </div>


    <!-- MAIN -->
    <main class="workspace">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <h1 class="page-heading">Pengaturan & Profil</h1>

            <!-- PROFILE CARD -->
            <div class="profile-card">

                <div class="avatar">
                    @if($user->avatar_path)
                        <img
                            src="{{ asset('storage/' . $user->avatar_path) }}"
                            alt="Foto profil"
                        >
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>

                <div class="profile-info">
                    <h2 class="profile-name">
                        {{ $user->name }}
                    </h2>

                    <p class="profile-email">
                        {{ $user->email }}
                    </p>

                    <span class="profile-badge">
                        <span class="material-symbols-outlined">person</span>
                        Akun PinTa
                    </span>
                </div>

                <div class="profile-status">
                    <span>Status Akun</span>
                    <strong>
                        {{ $user->status === 'active' ? 'Aktif' : 'Ditangguhkan' }}
                    </strong>
                </div>

            </div>


            <!-- MENU -->
            <nav class="side-menu">

                <a href="{{ route('account.edit') }}" class="active">
                    <span class="material-symbols-outlined">account_circle</span>
                    Profil Saya
                </a>

                <a href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined">storefront</span>
                    Pasar
                </a>

                @if($user->hasRole('pembeli'))
                    <a href="{{ route('orders.index') }}">
                        <span class="material-symbols-outlined">receipt_long</span>
                        Pesanan Saya
                    </a>
                @endif

                @if($user->hasRole('penjual'))
                    <a href="{{ route('seller.dashboard') }}">
                        <span class="material-symbols-outlined">inventory_2</span>
                        Beranda Penjual
                    </a>
                @endif

                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="material-symbols-outlined">logout</span>
                    Keluar Akun
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" hidden>
                    @csrf
                </form>

            </nav>


            <div class="security-card">
                <strong>
                    <span class="material-symbols-outlined">verified_user</span>
                    Keamanan Akun PinTa
                </strong>

                Pastikan informasi kontak dan alamat Anda selalu diperbarui
                agar memudahkan komunikasi selama proses transaksi.
            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <section class="main-content">

            <div class="section-heading">
                <div>
                    <h2>Informasi Akun</h2>
                    <p>
                        Kelola identitas dan informasi kontak yang terhubung
                        dengan akun PinTa Anda.
                    </p>
                </div>

                <span class="verified-badge">
                    <span class="material-symbols-outlined">verified</span>
                    Akun PinTa
                </span>
            </div>


            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="material-symbols-outlined">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif


            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali informasi berikut:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- ACCOUNT FORM -->
            <form
                action="{{ route('account.update') }}"
                method="POST"
                enctype="multipart/form-data"
                class="form-card"
            >

                @csrf
                @method('PUT')

                <div class="card-intro">
                    <h3>Data Pribadi</h3>
                    <p>
                        Pastikan data yang Anda masukkan benar dan dapat
                        digunakan untuk keperluan transaksi.
                    </p>
                </div>

                <!-- FOTO PROFIL -->
                <div class="form-row">

                    <label class="field-label">
                        <span class="material-symbols-outlined">photo_camera</span>
                        Foto Profil
                    </label>

                    <div class="field-control">

                        <div style="display:flex; align-items:center; gap:18px; flex-wrap:wrap;">

                            <!-- Preview Foto -->
                            <div class="avatar-preview" id="avatarPreview">
                                @if($user->avatar_path)
                                    <img
                                        src="{{ asset('storage/' . $user->avatar_path) }}"
                                        alt="Foto Profil"
                                        id="previewImage"
                                    >
                                @else
                                    <span id="avatarInitial">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>

                                    <img
                                        src=""
                                        alt="Preview Foto"
                                        id="previewImage"
                                        style="display:none;"
                                    >
                                @endif
                            </div>

                            <div>
                                <label for="avatar" class="btn btn-primary">
                                    <span class="material-symbols-outlined">
                                        photo_camera
                                    </span>
                                    Pilih Foto
                                </label>

                                <input
                                    type="file"
                                    id="avatar"
                                    name="avatar"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden
                                >

                                <p class="field-hint">
                                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </p>

                                @error('avatar')
                                    <p class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>
                </div>


                <!-- NAMA -->
                <div class="form-row">

                    <label for="name" class="field-label">
                        <span class="material-symbols-outlined">badge</span>
                        Nama Lengkap
                        <span class="required">*</span>
                    </label>

                    <div class="field-control">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="100"
                            required
                            class="{{ $errors->has('name') ? 'input-error' : '' }}"
                        >

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- EMAIL -->
                <div class="form-row">

                    <label for="email" class="field-label">
                        <span class="material-symbols-outlined">mail</span>
                        Email Terdaftar
                        <span class="required">*</span>
                    </label>

                    <div class="field-control">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan alamat email"
                            maxlength="150"
                            required
                            class="{{ $errors->has('email') ? 'input-error' : '' }}"
                        >

                        <p class="field-hint">
                            Gunakan email aktif yang dapat Anda akses.
                        </p>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- PHONE -->
                <div class="form-row">

                    <label for="phone" class="field-label">
                        <span class="material-symbols-outlined">chat</span>
                        Nomor WhatsApp
                    </label>

                    <div class="field-control">

                        <div class="phone-wrap">
                            <div class="phone-prefix">+62</div>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                inputmode="numeric"
                                pattern="[0-9]{1,12}"
                                maxlength="12"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="81234567890"
                                class="{{ $errors->has('phone') ? 'input-error' : '' }}"
                            >
                        </div>

                        <p class="field-hint">
                            Masukkan nomor tanpa kode negara +62.
                            Contoh: 81234567890.
                        </p>

                        @error('phone')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>


                <!-- IDENTITY NUMBER -->
                <div class="form-row">

                    <label for="identity_number" class="field-label">
                        <span class="material-symbols-outlined">fingerprint</span>
                        Nomor Identitas
                        <span class="optional">(Opsional)</span>
                    </label>

                    <div class="field-control">
                        <input
                            type="text"
                            id="identity_number"
                            name="identity_number"
                            value="{{ old('identity_number', $user->identity_number) }}"
                            placeholder="Masukkan nomor identitas"
                            maxlength="30"
                            class="{{ $errors->has('identity_number') ? 'input-error' : '' }}"
                        >

                        <p class="field-hint">
                            Informasi ini bersifat opsional. Jangan masukkan
                            NIK apabila tidak diperlukan.
                        </p>

                        @error('identity_number')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- ADDRESS -->
                <div class="form-row">

                    <label for="address" class="field-label">
                        <span class="material-symbols-outlined">location_on</span>
                        Alamat Lengkap
                    </label>

                    <div class="field-control">
                        <textarea
                            id="address"
                            name="address"
                            placeholder="Masukkan alamat lengkap Anda..."
                            maxlength="1000"
                            class="{{ $errors->has('address') ? 'input-error' : '' }}"
                        >{{ old('address', $user->address) }}</textarea>

                        <p class="field-hint">
                            Contoh: Nama jalan, nomor rumah/kosan, RT/RW,
                            kelurahan, kecamatan, kota, dan kode pos.
                        </p>

                        @error('address')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- ACTION BUTTONS -->
                <div class="form-row">
                    <div></div>

                    <div class="form-actions">

                        <a href="{{ route('dashboard') }}" class="btn">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <span class="material-symbols-outlined">check</span>
                            Simpan Perubahan
                        </button>

                    </div>
                </div>

            </form>


            <!-- INFORMATION NOTE -->
            <div class="account-note">
                <span class="material-symbols-outlined">info</span>

                <p>
                    <strong>Informasi keamanan:</strong>
                    Perubahan informasi akun tidak akan mengubah password,
                    status akun, maupun hak akses Anda di PinTa.
                    Jangan membagikan informasi masuk kepada orang lain.
                </p>
            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        <strong>PINTA</strong> — Pindah Tangan Mahasiswa
        <br>
        Pasar Mahasiswa
    </footer>

    
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const avatarInput = document.getElementById('avatar');
        const previewImage = document.getElementById('previewImage');
        const avatarInitial = document.getElementById('avatarInitial');

        if (!avatarInput || !previewImage) return;

        let previewUrl = null;

        avatarInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            // Validasi ukuran maksimal 2 MB
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            // Validasi format gambar
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, PNG, atau WEBP.');
                this.value = '';
                return;
            }

            // Hapus preview sebelumnya
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            // Tampilkan preview baru
            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewImage.style.display = 'block';

            if (avatarInitial) {
                avatarInitial.style.display = 'none';
            }

        });

    });
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[type="file"]:not([hidden])').forEach(function (input) {
        if (input.dataset.localizedPicker === 'true') return;
        input.dataset.localizedPicker = 'true';
        const wrapper = document.createElement('div');
        wrapper.className = 'pinta-file-picker';
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'pinta-file-picker-button';
        button.textContent = 'Pilih gambar';
        const filename = document.createElement('span');
        filename.className = 'pinta-file-picker-name';
        filename.textContent = 'Belum ada gambar dipilih';
        button.addEventListener('click', function () { input.click(); });
        input.addEventListener('change', function () {
            const files = Array.from(input.files || []);
            filename.textContent = files.length ? files.map(file => file.name).join(', ') : 'Belum ada gambar dipilih';
        });
        input.style.display = 'none';
        wrapper.append(button, filename);
        input.insertAdjacentElement('afterend', wrapper);
    });
});
</script>
<style>
.pinta-file-picker{display:flex;align-items:center;flex-wrap:wrap;gap:10px;margin-top:7px}
.pinta-file-picker-button{border:1px solid #dfd3ca;border-radius:9px;padding:9px 13px;background:#f8f3ef;color:#70432f;font:inherit;font-size:12px;font-weight:600;cursor:pointer}
.pinta-file-picker-name{font-size:12px;color:#817a74;overflow-wrap:anywhere}
</style>
</body>
</html>
