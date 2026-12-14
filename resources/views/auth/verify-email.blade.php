<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <title>Verifikasi Email - PinTa</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;padding:22px;background:#f5f4f2;color:#302820;font-family:Arial,sans-serif}
        .card{width:100%;max-width:490px;padding:36px;background:#fff;border:1px solid #eadfd7;border-radius:20px;box-shadow:0 14px 40px #4b302014;text-align:center}
        .icon{width:66px;height:66px;margin:0 auto 20px;display:grid;place-items:center;border-radius:20px;background:#f3e6de;color:#8f563b;font-size:30px}
        h1{margin:0 0 12px;font-size:25px}
        p{color:#756b64;font-size:14px;line-height:1.7}
        .alert{padding:12px 14px;margin:18px 0;border-radius:10px;background:#edf8f0;color:#216b43;font-size:13px;line-height:1.6;text-align:left}
        button{width:100%;margin-top:12px;padding:14px;border:0;border-radius:30px;background:#8f563b;color:#fff;font-weight:700;cursor:pointer}
        .logout{display:inline-block;margin-top:20px;color:#8f563b;font-size:13px;text-decoration:none}
        .email{font-weight:700;color:#49382e;overflow-wrap:anywhere}
    </style>
</head>
<body>
    <main class="card">
        <div class="icon">✉</div>
        <h1>Verifikasi email kamu</h1>
        <p>Halo, <strong>{{ auth()->user()->name }}</strong>! Akun PinTa kamu sudah berhasil dibuat dan kamu sudah masuk.</p>
        <p>Kami mengirim tautan verifikasi ke:</p>
        <p class="email">{{ auth()->user()->email }}</p>
        <p>Buka email tersebut lalu klik tautan verifikasi. Sebelum email terverifikasi, fitur transaksi, barter, lelang, dan pengelolaan toko belum bisa digunakan.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit">Kirim ulang email verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:#eee;color:#51463f">Keluar</button>
        </form>
        <a class="logout" href="{{ route('dashboard') }}">Kembali melihat pasar</a>
    </main>
</body>
</html>
