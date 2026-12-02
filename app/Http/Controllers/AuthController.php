<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private const MAX_PIN_ATTEMPTS = 5;
    private const PIN_TTL_MINUTES = 5;

    // Menampilkan halaman Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'surel'    => 'required|email|unique:admin_user,surel',
            'password' => 'required|min:8|confirmed',
            'pin'      => 'required|digits:6',
        ], [
            'pin.required' => 'PIN 6 digit wajib diisi.',
            'pin.digits'   => 'PIN harus terdiri dari tepat 6 digit angka.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'surel'    => $request->surel,
            'password' => Hash::make($request->password),
            'pin'      => Hash::make($request->pin),
            'peran'    => 'editor',
            'aktif'    => true,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/dashboard');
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

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'surel' => 'Surel atau kata sandi tidak sesuai.',
            ])->onlyInput('surel');
        }

        // Tolak akun yang dinonaktifkan (RBAC).
        if (! $user->aktif) {
            return back()->withErrors([
                'surel' => 'Akun ini sedang dinonaktifkan.',
            ])->onlyInput('surel');
        }

        // Pastikan akun memiliki PIN 2FA sebelum masuk ke tahap verifikasi PIN.
        if (! $user->hasPin()) {
            return back()->withErrors([
                'surel' => 'Akun ini belum memiliki PIN 2FA. Hubungi superadmin untuk mengatur PIN.',
            ])->onlyInput('surel');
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
}
