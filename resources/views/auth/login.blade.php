<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk — ARAHIN Dasbor Admin</title>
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
        .card { width: 100%; max-width: 430px; border-radius: 26px; padding: 28px; background: rgba(250,250,247,0.90); backdrop-filter: blur(32px) saturate(175%); border: 1px solid rgba(255,255,255,0.88); box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.96), 0 22px 48px -12px rgba(32,36,32,0.14); }
        .brand { display: flex; align-items: center; gap: 8px; }
        .brand b { font-size: 21px; font-weight: 700; letter-spacing: -0.04em; }
        .brand img { width: 24px; height: 24px; object-fit: contain; display: block; border-radius: 7px; }
        h1 { font-size: 23px; font-weight: 700; margin: 20px 0 4px 0; }
        p.sub { font-size: 13px; color: var(--ink-2); margin: 0 0 20px 0; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; height: 44px; padding: 0 13px; border-radius: 12px; background: #FAFAF7; border: 1px solid var(--earth-beige); font-size: 13.5px; outline: none; color: var(--ink-1); }
        input:focus { border-color: var(--forest-green); box-shadow: 0 0 0 3px rgba(63,107,79,0.12); }
        .field { margin-bottom: 13px; }
        .btn { width: 100%; height: 46px; border: none; border-radius: 13px; background: var(--forest-green); color: var(--warm-white); font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.22), 0 6px 16px -4px rgba(63,107,79,0.34); transition: background 0.15s ease, transform 0.12s ease; }
        .btn:hover { background: var(--deep-forest); }
        .btn:active { transform: scale(0.99); }
        .err { padding: 10px 13px; border-radius: 12px; background: rgba(184,111,82,0.14); border: 1px solid rgba(184,111,82,0.3); color: var(--terracotta); font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
        .foot { text-align: center; margin-top: 18px; font-size: 12px; color: var(--ink-2); }
        .foot a { color: var(--forest-green); font-weight: 700; text-decoration: none; }

        /* Tombol Masuk dengan Google */
        .divider { display: flex; align-items: center; gap: 10px; margin: 16px 0 12px 0; color: var(--ink-2); font-size: 11.5px; font-weight: 600; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(216, 203, 181, 0.9); }
        .btn-google {
            display: flex; align-items: center; justify-content: center; gap: 9px;
            width: 100%; height: 46px; border-radius: 13px;
            border: 1px solid var(--earth-beige); background: #FAFAF7; color: var(--ink-1);
            font-weight: 600; font-size: 13.5px; text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn-google:hover { background: var(--soft-cream); border-color: #C8B79B; }
        .flash { padding: 10px 13px; border-radius: 12px; font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
        .flash-ok { background: var(--sage); border: 1px solid #C9D6BC; color: #294936; }

        /* Jendela Modal Verifikasi PIN 6 Digit (2FA) */
        .pin-backdrop {
            position: fixed; inset: 0; z-index: 50;
            background: rgba(32, 36, 32, 0.34);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            display: flex; align-items: center; justify-content: center; padding: 20px;
            animation: fadeIn 0.18s ease;
        }
        .pin-window {
            width: 100%; max-width: 420px; border-radius: 26px; padding: 28px;
            background: rgba(250, 250, 247, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.94);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.98), 0 28px 60px -14px rgba(32, 36, 32, 0.28);
            animation: popIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .pin-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 11px; border-radius: 999px;
            background: var(--sage); color: var(--forest-green);
            font-size: 11px; font-weight: 700; letter-spacing: 0.04em;
        }
        .pin-title { font-size: 21px; font-weight: 700; margin: 14px 0 5px 0; letter-spacing: -0.02em; }
        .pin-sub { font-size: 13px; color: var(--ink-2); margin: 0 0 16px 0; line-height: 1.45; }
        .pin-account {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 14px;
            background: var(--soft-cream); border: 1px solid rgba(216, 203, 181, 0.55);
            margin-bottom: 18px;
        }
        .pin-avatar {
            width: 36px; height: 36px; border-radius: 11px; flex-shrink: 0;
            background: var(--forest-green); color: var(--warm-white);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .pin-boxes {
            display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px;
            margin: 8px 0 12px 0;
        }
        .pin-digit {
            width: 100%; height: 52px; padding: 0; text-align: center;
            font-size: 21px; font-weight: 700; border-radius: 14px;
            background: #FFFFFF; border: 1.5px solid var(--earth-beige);
            font-variant-numeric: tabular-nums; transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.1s ease;
        }
        .pin-digit:focus {
            border-color: var(--forest-green);
            box-shadow: 0 0 0 3px rgba(63, 107, 79, 0.15);
            transform: translateY(-1px);
        }
        .pin-tools {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 18px; font-size: 12px; color: var(--ink-2);
        }
        .pin-toggle {
            display: inline-flex; align-items: center; gap: 6px;
            cursor: pointer; user-select: none; margin: 0; font-weight: 500;
        }
        .pin-toggle input { width: 15px; height: 15px; accent-color: var(--forest-green); margin: 0; }
        .btn-cancel {
            width: 100%; height: 42px; margin-top: 10px;
            border-radius: 13px; border: 1px solid var(--earth-beige);
            background: transparent; color: var(--ink-2);
            font-weight: 600; font-size: 13px; cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn-cancel:hover { background: var(--soft-cream); color: var(--ink-1); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes popIn { from { opacity: 0; transform: translateY(10px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
    </style>
</head>
<body>
    <div class="card" @if (!empty($pending2fa)) aria-hidden="true" @endif>
        <div class="brand"><b>ARAHIN</b><img src="{{ asset('img/logo-arahin.png') }}" alt="Logo ARAHIN"></div>
        <h1>Masuk Dasbor Admin</h1>
        <p class="sub">Pengelolaan lapisan data mobilitas Purwokerto &amp; Banyumas.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="flash flash-ok">{{ session('success') }}</div>
        @endif

        @if (session('status'))
            <div class="flash flash-ok">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label>Surel Admin</label>
                <input type="email" name="surel" value="{{ old('surel', $pending2fa['surel'] ?? '') }}" placeholder="nama@arahin.id" required @if (empty($pending2fa)) autofocus @endif />
            </div>
            <div class="field">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="••••••••" required />
            </div>
            <button type="submit" class="btn">Masuk ke Konsol</button>
        </form>

        <div class="divider"><span>atau</span></div>

        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.7-.4-3.9z"/>
                <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                <path fill="#4CAF50" d="M24 44c5.5 0 10.4-2.1 14.1-5.5l-6.5-5.5C29.6 34.6 26.9 36 24 36c-5.3 0-9.7-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.3-2.2 4.2-4.1 5.6l6.5 5.5C40.9 36.5 44 30.9 44 24c0-1.3-.1-2.7-.4-3.9z"/>
            </svg>
            <span>Masuk dengan Google</span>
        </a>

        <div class="foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></div>
    </div>

    @if (!empty($pending2fa))
        <div class="pin-backdrop" role="dialog" aria-modal="true" aria-labelledby="pinModalTitle">
            <div class="pin-window">
                <div class="pin-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>VERIFIKASI 2FA · PIN</span>
                </div>

                <h2 id="pinModalTitle" class="pin-title">Masukkan PIN 6 Digit</h2>
                <p class="pin-sub">Masukkan kode PIN yang telah ditentukan pada akun admin untuk melanjutkan ke dasbor.</p>

                <div class="pin-account">
                    <div class="pin-avatar">{{ strtoupper(substr($pending2fa['nama'] ?? 'A', 0, 1)) }}</div>
                    <div style="min-width:0;">
                        <div style="font-size:13px; font-weight:700; color:var(--ink-1); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $pending2fa['nama'] }}</div>
                        <div style="font-size:11.5px; color:var(--ink-2); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $pending2fa['surel'] }}</div>
                    </div>
                </div>

                @if ($errors->pin->any())
                    <div class="err">{{ $errors->pin->first() }}</div>
                @endif

                <form id="pinVerifyForm" method="POST" action="{{ route('login.pin') }}">
                    @csrf
                    <input type="hidden" name="pin" id="pinCombined" value="" />
                    <label for="pinDigit0">Kode PIN Keamanan</label>
                    <div class="pin-boxes">
                        @for ($i = 0; $i < 6; $i++)
                            <input
                                id="pinDigit{{ $i }}"
                                class="pin-digit"
                                type="password"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                maxlength="1"
                                aria-label="Digit PIN {{ $i + 1 }}"
                                required
                            />
                        @endfor
                    </div>

                    <div class="pin-tools">
                        <label class="pin-toggle">
                            <input type="checkbox" id="togglePinVisibility" />
                            <span>Tampilkan PIN</span>
                        </label>
                        <span>6 digit angka</span>
                    </div>

                    <button type="submit" class="btn">Verifikasi &amp; Masuk</button>
                </form>

                <form method="POST" action="{{ route('login.pin.cancel') }}">
                    @csrf
                    <button type="submit" class="btn-cancel">Batal &amp; Ganti Akun</button>
                </form>
            </div>
        </div>

        <script>
            (function () {
                const inputs = Array.from(document.querySelectorAll('.pin-digit'));
                const hidden = document.getElementById('pinCombined');
                const form = document.getElementById('pinVerifyForm');
                const toggle = document.getElementById('togglePinVisibility');

                function syncPin() {
                    hidden.value = inputs.map(el => el.value).join('');
                }

                inputs.forEach((input, idx) => {
                    input.addEventListener('input', (e) => {
                        const digits = e.target.value.replace(/\D/g, '');
                        if (digits.length > 1) {
                            digits.slice(0, 6).split('').forEach((d, i) => {
                                if (inputs[i]) inputs[i].value = d;
                            });
                            const nextIdx = Math.min(digits.length, 5);
                            inputs[nextIdx].focus();
                        } else {
                            e.target.value = digits;
                            if (digits && idx < inputs.length - 1) {
                                inputs[idx + 1].focus();
                            }
                        }
                        syncPin();
                    });

                    input.addEventListener('keydown', (e) => {
                        if (e.key === 'Backspace' && !input.value && idx > 0) {
                            inputs[idx - 1].value = '';
                            inputs[idx - 1].focus();
                            syncPin();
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
                        syncPin();
                        const focusIdx = Math.min(pasted.length, 5);
                        inputs[focusIdx].focus();
                    });
                });

                toggle?.addEventListener('change', () => {
                    const type = toggle.checked ? 'text' : 'password';
                    inputs.forEach(el => { el.type = type; });
                });

                form?.addEventListener('submit', () => {
                    syncPin();
                });

                inputs[0]?.focus();
            })();
        </script>
    @endif
</body>
</html>
