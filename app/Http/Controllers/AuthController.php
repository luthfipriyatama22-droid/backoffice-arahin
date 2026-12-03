<?php

namespace App\Http\Controllers;

use App\Mail\KodeVerifikasiMail;
use App\Models\User;
use App\Services\AuditService;
use App\Support\KodeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    private const MAX_PIN_ATTEMPTS = 5;
    private const PIN_TTL_MINUTES = 5;

    /** Masa berlaku kode verifikasi email & batas percobaannya. */
    private const KODE_TTL_MINUTES = 10;
    private const MAX_KODE_ATTEMPTS = 5;

    // Menampilkan halaman Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun: kirim kode verifikasi ke email, akun belum aktif
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'surel'    => 'required|email|unique:admin_user,surel',
            'password' => 'required|min:8|confirmed',
        ]);

        // Kode 6 digit yang dikirim ke surel pendaftar.
        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create([
            'name'     => $request->name,
            'surel'    => $request->surel,
            'password' => Hash::make($request->password),
            'peran'    => 'editor',
            // Aktif setelah kode verifikasi email dimasukkan.
            'aktif'    => false,
            'kode_verifikasi'       => Hash::make($kode),
            'kode_kedaluwarsa_pada' => now()->addMinutes(self::KODE_TTL_MINUTES),
            'percobaan_verifikasi'  => 0,
        ]);

        $terkirim = $this->kirimKodeVerifikasi($user, $kode);

        $request->session()->put('verifikasi_surel', $user->surel);

        return redirect()->route('verifikasi.email')->with(
            $terkirim ? 'status' : 'error',
            $terkirim
                ? 'Kode verifikasi 6 digit sudah dikirim ke ' . $user->surel . '.'
                : 'Akun dibuat, tetapi email verifikasi gagal dikirim. Periksa konfigurasi MAIL_* lalu klik "Kirim ulang kode".'
        );
    }

    /** Halaman memasukkan kode verifikasi email. */
    public function showVerifikasi(Request $request)
    {
        $user = $this->penggunaMenungguVerifikasi($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Tidak ada pendaftaran yang menunggu verifikasi. Silakan daftar atau masuk.',
            ]);
        }

        return view('auth.verifikasi-email', [
            'nama'  => $user->name,
            'surel' => $user->surel,
            // Mode pengembangan (MAIL_MAILER=log): email tidak benar-benar dikirim,
            // jadi kode terakhir dari log ditampilkan di halaman agar pendaftaran
            // tetap bisa diselesaikan tanpa SMTP.
            'kodeDev' => KodeLog::modeLog()
                ? (KodeLog::terakhir($user->surel)['kode'] ?? null)
                : null,
        ]);
    }

    /** Memeriksa kode verifikasi email lalu mengaktifkan akun. */
    public function verifikasiKode(Request $request)
    {
        $user = $this->penggunaMenungguVerifikasi($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Sesi verifikasi tidak ditemukan. Silakan masuk kembali.',
            ]);
        }

        $validated = $request->validateWithBag('verifikasi', [
            'kode' => 'required|digits:6',
        ], [
            'kode.required' => 'Masukkan kode verifikasi 6 digit.',
            'kode.digits'   => 'Kode verifikasi harus terdiri dari tepat 6 digit angka.',
        ]);

        if ($user->kode_kedaluwarsa_pada && $user->kode_kedaluwarsa_pada->isPast()) {
            return back()->withErrors([
                'kode' => 'Kode verifikasi sudah kedaluwarsa. Klik "Kirim ulang kode" untuk mendapat kode baru.',
            ], 'verifikasi');
        }

        if ((int) $user->percobaan_verifikasi >= self::MAX_KODE_ATTEMPTS) {
            return back()->withErrors([
                'kode' => 'Terlalu banyak percobaan. Klik "Kirim ulang kode" untuk mendapat kode baru.',
            ], 'verifikasi');
        }

        if (! Hash::check($validated['kode'], (string) $user->kode_verifikasi)) {
            $user->increment('percobaan_verifikasi');
            $sisa = max(0, self::MAX_KODE_ATTEMPTS - (int) $user->percobaan_verifikasi);

            return back()->withErrors([
                'kode' => "Kode verifikasi tidak sesuai. Sisa percobaan: {$sisa}x.",
            ], 'verifikasi');
        }

        $user->update([
            'aktif'                 => true,
            'kode_verifikasi'       => null,
            'kode_kedaluwarsa_pada' => null,
            'percobaan_verifikasi'  => 0,
        ]);

        $request->session()->forget('verifikasi_surel');

        AuditService::catat('verifikasi_email', 'admin_user', $user->id, null, [
            'nama'  => $user->name,
            'surel' => $user->surel,
        ]);

        return redirect()->route('login')->with(
            'success',
            'Email ' . $user->surel . ' berhasil diverifikasi. Silakan masuk dengan kata sandi dan PIN Anda.'
        );
    }

    /** Kirim ulang kode verifikasi baru. */
    public function kirimUlangKode(Request $request)
    {
        $user = $this->penggunaMenungguVerifikasi($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Sesi verifikasi tidak ditemukan. Silakan daftar atau masuk kembali.',
            ]);
        }

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'kode_verifikasi'       => Hash::make($kode),
            'kode_kedaluwarsa_pada' => now()->addMinutes(self::KODE_TTL_MINUTES),
            'percobaan_verifikasi'  => 0,
        ]);

        $terkirim = $this->kirimKodeVerifikasi($user, $kode);

        return back()->with(
            $terkirim ? 'status' : 'error',
            $terkirim
                ? 'Kode verifikasi baru sudah dikirim ke ' . $user->surel . '.'
                : 'Gagal mengirim email. Periksa konfigurasi MAIL_* pada .env.'
        );
    }

    // Menampilkan halaman Login (serta jendela verifikasi PIN bila tahap 1 sudah lolos)
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        $pending2fa = $request->session()->get('2fa_pending');

        if ($pending2fa && ($pending2fa['expires_at'] ?? 0) < now()->timestamp) {
            $request->session()->forget('2fa_pending');
            $pending2fa = null;
        }

        return view('auth.login', [
            'pending2fa' => $pending2fa,
        ]);
    }

    // Tahap 1 Login: verifikasi surel & kata sandi, lalu buka jendela PIN 6 digit
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'surel'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('surel', $credentials['surel'])->first();

        // Akun hasil pendaftaran yang belum memasukkan kode verifikasi email.
        if ($user && $user->butuhVerifikasiEmail()) {
            $request->session()->put('verifikasi_surel', $user->surel);

            return redirect()->route('verifikasi.email')->with(
                'status',
                'Akun belum diverifikasi. Masukkan kode 6 digit yang dikirim ke ' . $user->surel . '.'
            );
        }

        // Akun yang dibuat lewat Google tidak punya kata sandi lokal.
        if ($user && blank($user->password)) {
            return back()->withErrors([
                'surel' => 'Akun ini terdaftar lewat Google. Gunakan tombol "Masuk dengan Google".',
            ])->onlyInput('surel');
        }

        if (! $user || ! Hash::check($credentials['password'], (string) $user->password)) {
            return back()->withErrors([
                'surel' => 'Surel atau kata sandi tidak sesuai.',
            ])->onlyInput('surel');
        }

        // Bersihkan kode verifikasi yang tertinggal pada akun yang sudah aktif,
        // agar tidak lagi dianggap menunggu verifikasi email.
        if (filled($user->kode_verifikasi)) {
            $user->update([
                'kode_verifikasi'       => null,
                'kode_kedaluwarsa_pada' => null,
                'percobaan_verifikasi'  => 0,
            ]);
        }

        // Tolak akun yang dinonaktifkan (RBAC).
        if (! $user->aktif) {
            return back()->withErrors([
                'surel' => 'Akun ini sedang dinonaktifkan.',
            ])->onlyInput('surel');
        }

        // Akun tanpa PIN (mis. hasil pendaftaran mandiri) boleh langsung masuk.
        // PIN bersifat opsional dan hanya diatur superadmin lewat layar Akun Admin.
        if (! $user->hasPin()) {
            Auth::login($user);
            $request->session()->regenerate();

            AuditService::catat('login', 'admin_user', $user->id, null, [
                'nama'   => $user->name,
                'metode' => 'sandi',
            ]);

            return redirect('/dashboard');
        }

        // Simpan status verifikasi tahap 1 di sesi server (belum Auth::login sebelum PIN valid).
        $request->session()->put('2fa_pending', [
            'user_id'    => $user->id,
            'surel'      => $user->surel,
            'nama'       => $user->name,
            'expires_at' => now()->addMinutes(self::PIN_TTL_MINUTES)->timestamp,
            'attempts'   => 0,
        ]);

        return redirect()->route('login');
    }

    // Tahap 2 Login: verifikasi PIN 6 digit dari jendela modal
    public function verifyPin(Request $request)
    {
        $pending = $request->session()->get('2fa_pending');

        if (! $pending || ($pending['expires_at'] ?? 0) < now()->timestamp) {
            $request->session()->forget('2fa_pending');

            return redirect()->route('login')->withErrors([
                'surel' => 'Sesi verifikasi PIN telah kedaluwarsa. Silakan masuk ulang.',
            ]);
        }

        $validated = $request->validateWithBag('pin', [
            'pin' => 'required|digits:6',
        ], [
            'pin.required' => 'Masukkan kode PIN 6 digit terlebih dahulu.',
            'pin.digits'   => 'Kode PIN harus terdiri dari tepat 6 digit angka.',
        ]);

        $user = User::find($pending['user_id']);

        if (! $user || ! $user->aktif || ! $user->hasPin()) {
            $request->session()->forget('2fa_pending');

            return redirect()->route('login')->withErrors([
                'surel' => 'Akun tidak valid atau dinonaktifkan.',
            ]);
        }

        if (! Hash::check($validated['pin'], (string) $user->pin)) {
            $attempts = (int) ($pending['attempts'] ?? 0) + 1;

            if ($attempts >= self::MAX_PIN_ATTEMPTS) {
                $request->session()->forget('2fa_pending');

                AuditService::catat('login_gagal_pin', 'admin_user', $user->id, null, [
                    'nama'   => $user->name,
                    'alasan' => 'melebihi_batas_percobaan_pin',
                ]);

                return redirect()->route('login')->withErrors([
                    'surel' => 'Terlalu banyak percobaan PIN salah (' . self::MAX_PIN_ATTEMPTS . 'x). Silakan masuk ulang.',
                ]);
            }

            $pending['attempts'] = $attempts;
            $request->session()->put('2fa_pending', $pending);

            $sisa = self::MAX_PIN_ATTEMPTS - $attempts;

            return redirect()->route('login')->withErrors([
                'pin' => "Kode PIN tidak sesuai. Sisa percobaan: {$sisa}x.",
            ], 'pin');
        }

        $request->session()->forget('2fa_pending');

        Auth::login($user);
        $request->session()->regenerate();

        // Catat login ke audit log.
        AuditService::catat('login', 'admin_user', Auth::id(), null, [
            'nama'   => Auth::user()->name,
            'metode' => 'sandi+pin_2fa',
        ]);

        return redirect('/dashboard');
    }

    // Batalkan tahap verifikasi PIN dan kembali ke halaman masuk
    public function cancelPin(Request $request)
    {
        $request->session()->forget('2fa_pending');

        return redirect()->route('login');
    }

    // Memproses Logout
    public function logout(Request $request)
    {
        // Catat logout sebelum sesi dihapus.
        AuditService::catat('logout', 'admin_user', Auth::id(), null, ['nama' => Auth::user()?->name]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /** Akun yang sedang menunggu verifikasi email pada sesi ini. */
    private function penggunaMenungguVerifikasi(Request $request): ?User
    {
        $surel = (string) $request->session()->get('verifikasi_surel', '');

        if ($surel === '') {
            return null;
        }

        $user = User::where('surel', $surel)->first();

        if (! $user || ! $user->butuhVerifikasiEmail()) {
            $request->session()->forget('verifikasi_surel');

            return null;
        }

        return $user;
    }

    /** Kirim email berisi kode verifikasi. Mengembalikan false bila pengiriman gagal. */
    private function kirimKodeVerifikasi(User $user, string $kode): bool
    {
        try {
            Mail::to($user->surel)->send(new KodeVerifikasiMail(
                $kode,
                $user->name,
                self::KODE_TTL_MINUTES
            ));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim kode verifikasi email', [
                'surel' => $user->surel,
                'pesan' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
