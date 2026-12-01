<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use App\Support\Peran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/** Kelola akun admin & peran (CRUD ARAHIN §6.10). */
class AdminUserController extends Controller
{
    public function index()
    {
        return view('arahin.admin', [
            'users' => User::orderBy('id')->get(),
        ]);
    }

    /** Tambah akun admin. */
    public function store(Request $request)
    {
        $this->izinkan('crudAdmin');

        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'surel'    => 'required|email|unique:admin_user,surel',
            'peran'    => 'required|in:' . implode(',', Peran::semua()),
            'password' => 'required|string|min:6',
        ]);

        $user = User::create($data + ['aktif' => true]);

        AuditService::catat('create', 'admin_user', $user->id, null, ['nama' => $user->name, 'peran' => $user->peran]);

        return back()->with('success', "Akun \"{$user->name}\" ({$user->peran}) ditambahkan.");
    }

    /** Aktif / nonaktifkan akun (akun tidak dihapus agar jejak audit utuh). */
    public function toggle(User $user)
    {
        $this->izinkan('crudAdmin');

        if ($user->aktif && $user->peran === Peran::SUPERADMIN) {
            $superAktif = User::where('peran', Peran::SUPERADMIN)->where('aktif', true)->count();

            if ($superAktif <= 1) {
                return back()->with('error', 'Tidak boleh menonaktifkan superadmin aktif terakhir.');
            }
        }

        $user->update(['aktif' => ! $user->aktif]);

        AuditService::catat('update', 'admin_user', $user->id,
            ['aktif' => ! $user->aktif], ['aktif' => $user->aktif]);

        return back()->with('success', "Status akun {$user->name} diperbarui.");
    }

    /** Reset kata sandi akun. */
    public function reset(Request $request, User $user)
    {
        $this->izinkan('crudAdmin');

        $data = $request->validate(['password' => 'required|string|min:6']);

        $user->update(['password' => Hash::make($data['password'])]);

        AuditService::catat('update', 'admin_user', $user->id, null, ['aksi' => 'reset_sandi']);

        return back()->with('success', "Kata sandi akun {$user->name} direset.");
    }
}
