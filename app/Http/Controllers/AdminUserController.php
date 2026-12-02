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
        $this->izinkan('crudAdmin');

        return view('arahin.admin', [
            'users' => User::orderBy('id')->get(),
        ]);
    }

    /** Tambah akun admin beserta PIN 6 digit (2FA). */
    public function store(Request $request)
    {
        $this->izinkan('crudAdmin');

        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'surel'    => 'required|email|unique:admin_user,surel',
            'peran'    => 'required|in:' . implode(',', Peran::semua()),
            'password' => 'required|string|min:6',
            'pin'      => 'required|digits:6',
        ], [
            'pin.required' => 'PIN 6 digit wajib diisi.',
            'pin.digits'   => 'PIN harus terdiri dari tepat 6 digit angka.',
        ]);

        $user = User::create($data + ['aktif' => true]);

        AuditService::catat('create', 'admin_user', $user->id, null, [
            'nama'    => $user->name,
            'peran'   => $user->peran,
            'pin_2fa' => 'aktif',
        ]);

        return back()->with('success', "Akun \"{$user->name}\" ({$user->peran}) ditambahkan beserta PIN 2FA.");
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

    /** Ubah PIN 6 digit (2FA) akun admin. */
    public function updatePin(Request $request, User $user)
    {
        $this->izinkan('crudAdmin');

        $data = $request->validate([
            'pin' => 'required|digits:6',
        ], [
            'pin.required' => 'PIN baru wajib diisi.',
            'pin.digits'   => 'PIN harus terdiri dari tepat 6 digit angka.',
        ]);

        $user->update(['pin' => Hash::make($data['pin'])]);

        AuditService::catat('update', 'admin_user', $user->id, null, ['aksi' => 'ubah_pin']);

        return back()->with('success', "PIN 2FA akun {$user->name} berhasil diubah.");
    }

    /**
     * Ubah peran (RBAC) akun admin lain. Khusus superadmin.
     * Peran akun sendiri tidak boleh diubah agar tidak terjadi lockout.
     */
    public function updatePeran(Request $request, User $user)
    {
        $this->izinkan('crudAdmin');

        $data = $request->validate([
            'peran' => 'required|in:' . implode(',', Peran::semua()),
        ], [
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in'       => 'Peran tidak dikenali.',
        ]);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Peran akun Anda sendiri tidak dapat diubah dari layar ini.');
        }

        $peranLama = $user->peran;

        if ($peranLama === Peran::SUPERADMIN && $data['peran'] !== Peran::SUPERADMIN && $user->aktif) {
            $superAktif = User::where('peran', Peran::SUPERADMIN)->where('aktif', true)->count();

            if ($superAktif <= 1) {
                return back()->with('error', 'Tidak boleh menurunkan peran superadmin aktif terakhir.');
            }
        }

        $user->update(['peran' => $data['peran']]);

        AuditService::catat('update', 'admin_user', $user->id,
            ['peran' => $peranLama], ['peran' => $data['peran']]);

        return back()->with('success',
            "Peran \"{$user->name}\" diubah dari " . Peran::label($peranLama) . ' menjadi ' . Peran::label($data['peran']) . '.');
    }

    /** Hapus akun admin lain. Khusus superadmin; akun sendiri & superadmin terakhir dilindungi. */
    public function destroy(User $user)
    {
        $this->izinkan('crudAdmin');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        if ($user->peran === Peran::SUPERADMIN && $user->aktif) {
            $superAktif = User::where('peran', Peran::SUPERADMIN)->where('aktif', true)->count();

            if ($superAktif <= 1) {
                return back()->with('error', 'Tidak boleh menghapus superadmin aktif terakhir.');
            }
        }

        $nama  = $user->name;
        $surel = $user->surel;
        $peran = $user->peran;

        $user->delete();

        AuditService::catat('delete', 'admin_user', null, [
            'nama' => $nama, 'surel' => $surel, 'peran' => $peran,
        ], null);

        return back()->with('success', "Akun \"{$nama}\" ({$surel}) dihapus permanen.");
    }
}
