<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Verifikasi Email — ARAHIN Dasbor Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root { --forest-green:#3F6B4F; --deep-forest:#294936; --warm-white:#FAFAF7; --soft-cream:#F5F4EE; --sage:#E5EBDD; --earth-beige:#D8CBB5; --terracotta:#B86F52; --ink-1:#202420; --ink-2:#737A73; }
        *, *::before, *::after { box-sizing: border-box; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; -webkit-font-smoothing: antialiased; }
        body {
            margin: 0; min-height: 100vh; color: var(--ink-1);
            display: flex; align-items: center; justify-content: center; padding: 22px;
            background:
                radial-gradient(circle at 86% 6%, rgba(229,235,221,0.85) 0%, transparent 45%),
                radial-gradient(circle at 12% 36%, rgba(216,203,181,0.36) 0%, transparent 50%),
                radial-gradient(circle at 75% 88%, rgba(229,235,221,0.60) 0%, transparent 48%),
                #FAFAF7;
        }
        .card { width: 100%; max-width: 470px; border-radius: 26px; padding: 28px; background: rgba(250,250,247,0.92); backdrop-filter: blur(32px) saturate(175%); border: 1px solid rgba(255,255,255,0.88); box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.96), 0 22px 48px -12px rgba(32,36,32,0.14); }
        .brand { display: flex; align-items: center; gap: 8px; }
        .brand b { font-size: 21px; font-weight: 700; letter-spacing: -0.04em; }
        .brand img { width: 24px; height: 24px; object-fit: contain; display: block; border-radius: 7px; }
        h1 { font-size: 23px; font-weight: 700; margin: 20px 0 4px 0; }
        p.sub { font-size: 13px; color: var(--ink-2); margin: 0 0 16px 0; line-height: 1.55; }
        .mail-chip { display: flex; align-items: center; gap: 10px; padding: 11px 13px; border-radius: 14px; background: var(--soft-cream); border: 1px solid rgba(216,203,181,0.55); margin-bottom: 18px; }
        .mail-icon { width: 34px; height: 34px; border-radius: 10px; background: var(--sage); color: var(--forest-green); display: flex; align-items: center; justify-content: center; flex: 0 0 auto; }
        .mail-chip small { display: block; font-size: 11px; color: var(--ink-2); }
        .mail-chip strong { font-size: 13px; word-break: break-all; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
        .boxes { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; margin-bottom: 8px; }
        .digit { width: 100%; height: 54px; padding: 0; text-align: center; font-size: 22px; font-weight: 700; border-radius: 14px; background: #FFFFFF; border: 1.5px solid var(--earth-beige); color: var(--ink-1); font-variant-numeric: tabular-nums; outline: none; transition: border-color .15s ease, box-shadow .15s ease, transform .1s ease; }
        .digit:focus { border-color: var(--forest-green); box-shadow: 0 0 0 3px rgba(63,107,79,0.15); transform: translateY(-1px); }
        .btn { width: 100%; height: 46px; margin-top: 12px; border: none; border-radius: 13px; background: var(--forest-green); color: var(--warm-white); font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.22), 0 6px 16px -4px rgba(63,107,79,0.34); transition: background .15s ease; }
        .btn:hover { background: var(--deep-forest); }
        .btn-ghost { width: 100%; height: 42px; margin-top: 9px; border-radius: 12px; border: 1px solid var(--earth-beige); background: transparent; color: var(--forest-green); font-weight: 600; font-size: 13px; cursor: pointer; transition: background .15s ease; }
        .btn-ghost:hover { background: var(--soft-cream); }
        .err { padding: 10px 13px; border-radius: 12px; background: rgba(184,111,82,0.14); border: 1px solid rgba(184,111,82,0.3); color: var(--terracotta); font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
        .flash { padding: 10px 13px; border-radius: 12px; font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
        .flash-ok { background: var(--sage); border: 1px solid #C9D6BC; color: #294936; }
        .flash-bad { background: rgba(184,111,82,0.14); border: 1px solid rgba(184,111,82,0.3); color: var(--terracotta); }
        .foot { text-align: center; margin-top: 16px; font-size: 12px; color: var(--ink-2); }
        .foot a { color: var(--forest-green); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand"><b>ARAHIN</b><img src="{{ asset('img/logo-arahin.png') }}" alt="Logo ARAHIN"></div>
        <h1>Verifikasi Email</h1>
        <p class="sub">Kami mengirim kode 6 digit ke email pendaftaran Anda. Masukkan kode tersebut untuk mengaktifkan akun.</p>

        <div class="mail-chip">
            <div class="mail-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
            </div>
            <div style="min-width:0;">
                <small>Kode dikirim ke</small>
                <strong>{{ $surel }}</strong>
            </div>
        </div>

        @if (session('status'))
            <div class="flash flash-ok">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-bad">{{ session('error') }}</div>
        @endif

        @if ($errors->verifikasi->any())
            <div class="err">{{ $errors->verifikasi->first() }}</div>
        @endif

        @if (! empty($kodeDev))
            <div class="flash flash-ok" style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
                <span>
                    <strong>Mode pengembangan:</strong> email tidak benar-benar dikirim
                    (<code>MAIL_MAILER=log</code>). Kode terakhir:
                    <strong id="kodeDev" class="tabular" style="letter-spacing:0.18em;">{{ $kodeDev }}</strong>
                </span>
                <button type="button" onclick="isiKodeDev()" class="btn-ghost"
                        style="width:auto; padding:0 12px; height:32px; font-size:12px; flex:0 0 auto;">
                    Isi otomatis
                </button>
            </div>
        @endif

        <form method="POST" action="{{ route('verifikasi.email.proses') }}">
            @csrf
            <input type="hidden" name="kode" id="kodeGabungan" value="" />
            <label for="kodeDigit0">Kode Verifikasi</label>
            <div class="boxes">
                @for ($i = 0; $i < 6; $i++)
                    <input
                        id="kodeDigit{{ $i }}"
                        class="digit"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="1"
                        aria-label="Digit kode {{ $i + 1 }}"
                        required
                    />
                @endfor
            </div>

            <button type="submit" class="btn">Verifikasi &amp; Aktifkan Akun</button>
        </form>

        <form method="POST" action="{{ route('verifikasi.email.kirimulang') }}">
            @csrf
            <button type="submit" class="btn-ghost">Kirim ulang kode</button>
        </form>

        <div class="foot">Sudah aktif? <a href="{{ route('login') }}">Masuk di sini</a></div>
    </div>

    <script>
        (function () {
            const inputs = Array.from(document.querySelectorAll('.digit'));
            const hidden = document.getElementById('kodeGabungan');

            function sync() {
                hidden.value = inputs.map(el => el.value).join('');
            }

            inputs.forEach((input, idx) => {
                input.addEventListener('input', (e) => {
                    const digits = e.target.value.replace(/\D/g, '');

                    if (digits.length > 1) {
                        digits.slice(0, 6).split('').forEach((d, i) => {
                            if (inputs[i]) inputs[i].value = d;
                        });
                        inputs[Math.min(digits.length, 5)].focus();
                    } else {
                        e.target.value = digits;
                        if (digits && idx < inputs.length - 1) inputs[idx + 1].focus();
                    }

                    sync();
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && idx > 0) {
                        inputs[idx - 1].value = '';
                        inputs[idx - 1].focus();
                        sync();
                    } else if (e.key === 'ArrowLeft' && idx > 0) {
                        inputs[idx - 1].focus();
                    } else if (e.key === 'ArrowRight' && idx < inputs.length - 1) {
                        inputs[idx + 1].focus();
                    }
                });

                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                    pasted.split('').forEach((d, i) => {
                        if (inputs[i]) inputs[i].value = d;
                    });
                    sync();
                    inputs[Math.min(pasted.length, 5)].focus();
                });
            });

            document.querySelector('form')?.addEventListener('submit', sync);
            inputs[0]?.focus();

            // Mode pengembangan: kode dari log langsung diisikan agar pendaftaran
            // bisa diselesaikan tanpa email sungguhan.
            if (document.getElementById('kodeDev')) isiKodeDev();
        })();

        function isiKodeDev() {
            const kode = (document.getElementById('kodeDev')?.textContent || '').replace(/\D/g, '').slice(0, 6);
            if (kode.length !== 6) return;

            const inputs = Array.from(document.querySelectorAll('.digit'));
            kode.split('').forEach((d, i) => { if (inputs[i]) inputs[i].value = d; });
            document.getElementById('kodeGabungan').value = kode;
            inputs[5]?.focus();
        }
    </script>
</body>
</html>