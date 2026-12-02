<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar — ARAHIN Dasbor Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root { --forest-green:#3F6B4F; --deep-forest:#294936; --warm-white:#FAFAF7; --earth-beige:#D8CBB5; --terracotta:#B86F52; --ink-1:#202420; --ink-2:#737A73; }
        *, *::before, *::after { box-sizing: border-box; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; -webkit-font-smoothing: antialiased; }
        body { margin: 0; min-height: 100vh; color: var(--ink-1); display: flex; align-items: center; justify-content: center; padding: 22px;
            background:
                radial-gradient(circle at 86% 6%, rgba(229,235,221,0.85) 0%, transparent 45%),
                radial-gradient(circle at 12% 36%, rgba(216,203,181,0.36) 0%, transparent 50%),
                radial-gradient(circle at 75% 88%, rgba(229,235,221,0.60) 0%, transparent 48%),
                #FAFAF7; }
        .card { width: 100%; max-width: 430px; border-radius: 26px; padding: 28px; background: rgba(250,250,247,0.90); backdrop-filter: blur(32px) saturate(175%); border: 1px solid rgba(255,255,255,0.88); box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.96), 0 22px 48px -12px rgba(32,36,32,0.14); }
        .brand { display: flex; align-items: center; gap: 8px; }
        .brand b { font-size: 21px; font-weight: 700; letter-spacing: -0.04em; }
        .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--forest-green); }
        h1 { font-size: 23px; font-weight: 700; margin: 20px 0 4px 0; }
        p.sub { font-size: 13px; color: var(--ink-2); margin: 0 0 20px 0; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; height: 44px; padding: 0 13px; border-radius: 12px; background: #FAFAF7; border: 1px solid var(--earth-beige); font-size: 13.5px; outline: none; }
        input:focus { border-color: var(--forest-green); box-shadow: 0 0 0 3px rgba(63,107,79,0.12); }
        .field { margin-bottom: 13px; }
        .btn { width: 100%; height: 46px; border: none; border-radius: 13px; background: var(--forest-green); color: var(--warm-white); font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.22), 0 6px 16px -4px rgba(63,107,79,0.34); }
        .btn:hover { background: var(--deep-forest); }
        .err { padding: 10px 13px; border-radius: 12px; background: rgba(184,111,82,0.14); border: 1px solid rgba(184,111,82,0.3); color: var(--terracotta); font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
        .foot { text-align: center; margin-top: 18px; font-size: 12px; color: var(--ink-2); }
        .foot a { color: var(--forest-green); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand"><b>ARAHIN</b><span class="dot"></span></div>
        <h1>Daftar Akun</h1>
        <p class="sub">Akun baru mendapat peran <strong>Editor Data</strong>. Kode verifikasi 6 digit akan dikirim ke email Anda untuk mengaktifkan akun.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus />
            </div>
            <div class="field">
                <label>Surel</label>
                <input type="email" name="surel" value="{{ old('surel') }}" required />
            </div>
            <div class="field">
                <label>Kata Sandi</label>
                <input type="password" name="password" required />
            </div>
            <div class="field">
                <label>Ulangi Kata Sandi</label>
                <input type="password" name="password_confirmation" required />
            </div>
            <div class="field">
                <label>PIN Keamanan (6 Digit)</label>
                <input type="text" name="pin" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="6 digit angka" oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)" required />
            </div>
            <button type="submit" class="btn">Buat Akun</button>
        </form>

        <div class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
    </div>
</body>
</html>