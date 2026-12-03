<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Login memakai akun Google (OAuth 2.0 Authorization Code).
 *
 * Implementasi memakai HTTP client bawaan Laravel (tanpa paket tambahan):
 *   1. /auth/google          -> arahkan ke accounts.google.com
 *   2. /auth/google/callback -> tukar "code" menjadi access token,
 *                               ambil profil, lalu login/daftarkan admin.
 *
 * Kredensial diisi di .env: GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET,
 * GOOGLE_REDIRECT_URI (opsional).
 */
class GoogleAuthController extends Controller
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const USERINFO_URL = 'https://openidconnect.googleapis.com/v1/userinfo';

    /** Apakah kredensial Google sudah diisi dengan benar (bukan contoh). */
    public static function terkonfigurasi(): bool
    {
        return self::masalahKonfigurasi() === null;
    }

    /**
     * Mengembalikan pesan masalah konfigurasi, atau null bila sudah benar.
     * Mencegah nilai contoh (mis. "xxxx.apps.googleusercontent.com") dikirim ke
     * Google yang berujung halaman "Error 401: invalid_client".
     */
    public static function masalahKonfigurasi(): ?string
    {
        $id = trim((string) config('services.google.client_id'));
        $secret = trim((string) config('services.google.client_secret'));

        if ($id === '' || $secret === '') {
            return 'GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET masih kosong di .env.';
        }

        if (! preg_match('/^\d+-[a-z0-9]+\.apps\.googleusercontent\.com$/i', $id)) {
            return 'GOOGLE_CLIENT_ID belum benar (sekarang: "' . $id . '"). Tempel Client ID asli dari Google Cloud Console.';
        }

        if (strlen($secret) < 20) {
            return 'GOOGLE_CLIENT_SECRET terlalu pendek (masih contoh). Tempel Client secret asli, biasanya berawalan GOCSPX-.';
        }

        return null;
    }

    /** Langkah 1: arahkan pengguna ke halaman izin Google. */
    public function redirect(Request $request)
    {
        if (! self::terkonfigurasi()) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Login Google belum bisa dipakai. ' . self::masalahKonfigurasi()
                    . ' Panduan lengkap: docs/SETUP-GOOGLE-LOGIN.md — cek cepat: php artisan google:cek',
            ]);
        }

        $state = Str::random(48);
        $request->session()->put('google_oauth_state', $state);

        $url = self::AUTH_URL . '?' . http_build_query([
            'client_id'     => config('services.google.client_id'),
            'redirect_uri'  => $this->redirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
            'access_type'   => 'online',
        ]);

        return redirect()->away($url);
    }

    /** Langkah 2: terima "code" dari Google lalu selesaikan login. */
    public function callback(Request $request)
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Login Google dibatalkan atau ditolak.',
            ]);
        }

        $state = (string) $request->session()->pull('google_oauth_state', '');

        if ($state === '' || ! hash_equals($state, (string) $request->input('state'))) {
            return redirect()->route('login')->withErrors([
                'surel' => 'Sesi login Google tidak valid. Silakan coba lagi.',
            ]);
        }

        $code = (string) $request->input('code');

        if ($code === '') {
            return redirect()->route('login')->withErrors([
                'surel' => 'Kode otorisasi Google tidak diterima.',
            ]);
        }

        $token = $this->tukarKode($code);

        if (! $token instanceof Response || ! $token->successful()) {
            Log::warning('Google OAuth: gagal menukar code', ['respon' => $token?->body()]);

            return redirect()->route('login')->withErrors([
                'surel' => 'Gagal memverifikasi akun Google. Coba lagi sebentar.',
            ]);
        }

        $profil = Http::withToken($token->json('access_token'))
            ->acceptJson()
            ->get(self::USERINFO_URL);

        if (! $profil->successful() || blank($profil->json('email'))) {
            Log::warning('Google OAuth: gagal mengambil profil', ['respon' => $profil->body()]);

            return redirect()->route('login')->withErrors([
                'surel' => 'Profil Google tidak dapat dibaca. Coba lagi.',
            ]);
        }

        return $this->masukSebagaiAdmin($request, $profil->json());
    }

    /** Tukar authorization code menjadi access token. */
    private function tukarKode(string $code): ?Response
    {
        try {
            return Http::asForm()->acceptJson()->post(self::TOKEN_URL, [
                'code'          => $code,
                'client_id'     => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri'  => $this->redirectUri(),
                'grant_type'    => 'authorization_code',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Google OAuth: koneksi ke token endpoint gagal', ['pesan' => $e->getMessage()]);

            return null;
        }
    }

    /** Cocokkan profil Google dengan akun admin, daftarkan bila belum ada. */
    private function masukSebagaiAdmin(Request $request, array $profil)
    {
        $googleId = (string) $profil['sub'];
        $surel = (string) $profil['email'];
        $nama = trim((string) ($profil['name'] ?? '')) ?: Str::before($surel, '@');

        $user = User::where('google_id', $googleId)->first()
            ?? User::where('surel', $surel)->first();

        if ($user) {
            $lama = ['aktif' => (bool) $user->aktif, 'google_id' => $user->google_id];

            // Akun yang dinonaktifkan superadmin tetap ditolak.
            // Akun yang hanya menunggu verifikasi email TIDAK ditolak: Google
            // sudah memverifikasi identitasnya, jadi kode email tidak diperlukan.
            if (! $user->aktif && ! $user->butuhVerifikasiEmail()) {
                return redirect()->route('login')->withErrors([
                    'surel' => 'Akun ' . $surel . ' sedang dinonaktifkan. Hubungi superadmin.',
                ]);
            }

            $perubahan = [];

            if ($user->butuhVerifikasiEmail()) {
                $perubahan['kode_verifikasi']       = null;
                $perubahan['kode_kedaluwarsa_pada'] = null;
                $perubahan['percobaan_verifikasi']  = 0;
            }

            if (! $user->aktif) {
                $perubahan['aktif'] = true;
            }

            // Tautkan akun Google pada akun admin yang sudah ada.
            if (! $user->google_id) {
                $perubahan['google_id'] = $googleId;
            }

            if ($perubahan !== []) {
                $user->update($perubahan);

                AuditService::catat('update', 'admin_user', $user->id, $lama, [
                    'aktif'     => (bool) $user->aktif,
                    'google_id' => $user->google_id,
                    'sumber'    => 'aktivasi_via_login_google',
                ]);
            }
        } else {
            // Daftar otomatis sebagai Editor Data (peran paling terbatas untuk data POI).
            $user = User::create([
                'name'     => $nama,
                'surel'    => $surel,
                'password' => null,
                'google_id' => $googleId,
                'peran'    => 'editor',
                'aktif'    => true,
            ]);

            AuditService::catat('create', 'admin_user', $user->id, null, [
                'nama'   => $user->name,
                'surel'  => $user->surel,
                'sumber' => 'google',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        AuditService::catat('login', 'admin_user', $user->id, null, [
            'nama'   => $user->name,
            'metode' => 'google',
        ]);

        return redirect('/dashboard');
    }

    /** Redirect URI yang dikirim ke Google (harus terdaftar di Google Cloud Console). */
    private function redirectUri(): string
    {
        return (string) (config('services.google.redirect') ?: route('auth.google.callback'));
    }
}