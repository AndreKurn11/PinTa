<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/pinta-logo-tp.png') }}">
    <title>Verifikasi OTP — PinTa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#8f563b;--primary-dark:#74432f;--soft:#f3e6de;--page:#f5f4f2;--text:#292521;--muted:#817971;--line:#e9e4df;--danger:#a12622;--success:#216b43}
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100vh;display:grid;place-items:center;padding:22px;background:var(--page);color:var(--text);font-family:Inter,Arial,sans-serif}
        .card{width:100%;max-width:460px;padding:34px;background:#fff;border:1px solid var(--line);border-radius:20px;box-shadow:0 12px 35px #38271b0d}
        .brand{display:flex;align-items:center;gap:11px;margin-bottom:30px;color:var(--primary);font-weight:800;letter-spacing:1px}
        .brand-mark{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:var(--primary);color:#fff;font-size:22px}
        .icon{width:58px;height:58px;display:grid;place-items:center;margin-bottom:20px;border-radius:17px;background:var(--soft);font-size:27px}
        h1{font-size:24px;letter-spacing:-.7px;margin-bottom:9px}
        .intro{color:var(--muted);font-size:13px;line-height:1.7;margin-bottom:23px}
        .email{display:block;margin-top:5px;color:var(--text);font-weight:700;overflow-wrap:anywhere}
        .alert{padding:12px 14px;border-radius:10px;margin-bottom:16px;font-size:12px;line-height:1.6}
        .success{background:#edf8f0;border:1px solid #c7e6d0;color:var(--success)}
        .error{background:#fff0ef;border:1px solid #f1cfcc;color:var(--danger)}
        .error ul{padding-left:18px}
        label{display:block;margin-bottom:8px;font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#6f6861}
        input{width:100%;height:58px;padding:0 14px;border:1px solid var(--line);border-radius:11px;background:#faf9f8;text-align:center;font-size:25px;font-weight:800;letter-spacing:12px;color:var(--text);outline:none}
        input:focus{border-color:#c69b83;box-shadow:0 0 0 4px #8f563b12;background:#fff}
        .hint{margin-top:8px;color:var(--muted);font-size:11px;line-height:1.6}
        button{width:100%;min-height:47px;border:0;border-radius:30px;background:var(--primary);color:#fff;font-size:13px;font-weight:700;cursor:pointer}
        button:hover{background:var(--primary-dark)}
        .submit{margin-top:19px}
        .resend{margin-top:14px;background:#fff;color:var(--primary);border:1px solid #dfcabe}
        .resend:hover{background:#fbf6f2;color:var(--primary-dark)}
        .back{display:block;margin-top:22px;text-align:center;color:var(--muted);font-size:12px;text-decoration:none}
        .back:hover{color:var(--primary)}
        @media(max-width:480px){.card{padding:26px 20px}h1{font-size:21px}}
    </style>
</head>
<body>
    <main class="card">
        <div class="brand"><span class="brand-mark">P</span><span>PINTA</span></div>
        <div class="icon" aria-hidden="true">✉</div>
        <h1>Verifikasi Masuk</h1>
        <p class="intro">
            Kami mengirimkan kode OTP 6 digit ke alamat email:
            <span class="email">{{ $email }}</span>
            Masukkan kode tersebut untuk menyelesaikan proses masuk.
        </p>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Periksa kembali kode OTP.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.otp.verify') }}" method="POST">
            @csrf
            <label for="otp">Kode OTP</label>
            <input
                id="otp"
                type="text"
                name="otp"
                value="{{ old('otp') }}"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                minlength="6"
                placeholder="••••••"
                aria-describedby="otp-hint"
                required
                autofocus
            >
            <p class="hint" id="otp-hint">Kode berlaku selama 5 menit. Jangan bagikan kode ini kepada siapa pun.</p>
            <button class="submit" type="submit">Verifikasi dan Masuk</button>
        </form>

        <form action="{{ route('login.otp.resend') }}" method="POST">
            @csrf
            <button class="resend" type="submit">Kirim Ulang OTP</button>
        </form>

        <a class="back" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </main>
    <script>
        document.getElementById('otp').addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 6);
        });
    </script>
</body>
</html>
