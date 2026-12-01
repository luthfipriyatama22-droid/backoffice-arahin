<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'surel' => 'required|email|unique:admin_user,surel',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'surel' => $request->surel,
            'password' => Hash::make($request->password),
            'peran' => 'editor',
            'aktif' => true,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    // Menampilkan halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'surel' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Tolak akun yang dinonaktifkan (RBAC).
            if (! Auth::user()->aktif) {
                Auth::logout();

                return back()->withErrors([
                    'surel' => 'Akun ini sedang dinonaktifkan.',
                ])->onlyInput('surel');
            }

            $request->session()->regenerate();

            // Catat login ke audit log.
            \App\Services\AuditService::catat('login', 'admin_user', Auth::id(), null, ['nama' => Auth::user()->name]);

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'surel' => 'Surel atau kata sandi tidak sesuai.',
        ])->onlyInput('surel');
    }

    // Memproses Logout
    public function logout(Request $request)
    {
        // Catat logout sebelum sesi dihapus.
        \App\Services\AuditService::catat('logout', 'admin_user', Auth::id(), null, ['nama' => Auth::user()?->name]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
