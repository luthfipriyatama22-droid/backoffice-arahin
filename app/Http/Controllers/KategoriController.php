<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Poi;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** CRUD kategori POI (CRUD ARAHIN §6.2). */
class KategoriController extends Controller
{
    /** Daftar kategori (layar Kategori POI). */
    public function index()
    {
        return view('arahin.kategori', [
            'kategori' => Kategori::orderBy('urutan')->get(),
        ]);
    }

    /** Tambah kategori. */
    public function store(Request $request)
    {
        $this->izinkan('crudKategori');

        $data = $request->validate([
            'nama'    => 'required|string|max:120|unique:kategori,nama',
            'grup'    => 'required|in:tujuan,singgah,mobilitas',
            'ikon'    => 'required|string|max:60',
            'warna'   => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'urutan'  => 'required|integer|min:0',
            'osm_tag' => 'nullable|string|max:160',
        ]);

        $data['aktif'] = true;
        $kategori = Kategori::create($data);

        AuditService::catat('create', 'kategori', $kategori->id, null, ['nama' => $kategori->nama, 'grup' => $kategori->grup]);

        return back()->with('success', "Kategori \"{$kategori->nama}\" ditambahkan.");
    }

    /** Ubah kategori. */
    public function update(Request $request, Kategori $kategori)
    {
        $this->izinkan('crudKategori');

        $data = $request->validate([
            'nama'    => 'required|string|max:120|unique:kategori,nama,' . $kategori->id,
            'grup'    => 'required|in:tujuan,singgah,mobilitas',
            'ikon'    => 'required|string|max:60',
            'warna'   => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'urutan'  => 'required|integer|min:0',
            'osm_tag' => 'nullable|string|max:160',
        ]);

        $lama = ['nama' => $kategori->nama, 'grup' => $kategori->grup];
        $kategori->update($data);

        AuditService::catat('update', 'kategori', $kategori->id, $lama, ['nama' => $kategori->nama, 'grup' => $kategori->grup]);

        return back()->with('success', "Kategori \"{$kategori->nama}\" diperbarui.");
    }

    /** Aktifkan / nonaktifkan kategori. */
    public function toggle(Kategori $kategori)
    {
        $this->izinkan('crudKategori');

        $kategori->update(['aktif' => ! $kategori->aktif]);

        AuditService::catat('update', 'kategori', $kategori->id, ['aktif' => ! $kategori->aktif], ['aktif' => $kategori->aktif]);

        return back()->with('success', "Kategori \"{$kategori->nama}\" " . ($kategori->aktif ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    /** Hapus kategori. Ditolak bila masih dipakai POI (integritas referensial ERD §3). */
    public function destroy(Kategori $kategori)
    {
        $this->izinkan('crudKategori');

        $nama = $kategori->nama;
        $jumlahPoi = Poi::where('kategori_id', $kategori->id)->count();

        if ($jumlahPoi > 0) {
            return back()->with('error', 'Kategori "' . $nama . '" tidak bisa dihapus: masih dipakai oleh ' . $jumlahPoi . ' POI (termasuk POI yang dihapus lembut). Pindahkan POI itu ke kategori lain terlebih dahulu.');
        }

        $kategori->delete();

        AuditService::catat('delete', 'kategori', $kategori->id, ['nama' => $nama], null);

        return back()->with('success', 'Kategori "' . $nama . '" dihapus.');
    }
}