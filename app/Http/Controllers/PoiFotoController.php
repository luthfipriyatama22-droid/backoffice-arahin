<?php

namespace App\Http\Controllers;

use App\Models\Poi;
use App\Models\PoiFoto;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** CRUD foto POI (CRUD ARAHIN §6.3). */
class PoiFotoController extends Controller
{
    /** Tambah foto ke sebuah POI: menerima unggahan berkas (foto) atau nama berkas (berkas). */
    public function store(Request $request, Poi $poi)
    {
        $this->izinkan('crudPoi');

        $data = $request->validate([
            'berkas'      => 'nullable|string|max:255',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'atribusi'    => 'nullable|string|max:255',
            'ganti_utama' => 'nullable|boolean',
        ], [
            'foto.image' => 'Berkas yang diunggah harus berupa gambar (jpg, png, webp, atau gif).',
            'foto.max'   => 'Ukuran foto maksimal 4 MB.',
        ]);

        if (! $request->hasFile('foto') && blank($data['berkas'] ?? null)) {
            return back()->with('error', 'Pilih berkas foto terlebih dahulu, atau isi nama berkas foto.');
        }

        // Unggahan sungguhan disimpan ke public/uploads/poi; nama berkas tetap diterima untuk kompatibilitas.
        $nama = $request->hasFile('foto')
            ? $this->simpanBerkas($request->file('foto'))
            : trim((string) $data['berkas']);

        $jadiUtama = $poi->fotos()->count() === 0 || $request->boolean('ganti_utama');

        if ($jadiUtama) {
            PoiFoto::where('poi_id', $poi->id)->update(['utama' => false]);
        }

        $foto = PoiFoto::create([
            'poi_id'   => $poi->id,
            'berkas'   => $nama,
            'atribusi' => trim((string) ($data['atribusi'] ?? '')) ?: 'Unggahan admin Arahin',
            'utama'    => $jadiUtama,
            'urutan'   => (int) $poi->fotos()->count() + 1,
            'lebar'    => 1200,
            'tinggi'   => 900,
        ]);

        AuditService::catat('update', 'poi_foto', $foto->id, null, ['poi_id' => $poi->id, 'berkas' => $foto->berkas]);

        return back()->with('success', "Foto \"{$foto->berkas}\" ditambahkan.");
    }

    /** Simpan berkas unggahan ke public/uploads/poi dan kembalikan nama berkasnya. */
    private function simpanBerkas(\Illuminate\Http\UploadedFile $berkas): string
    {
        $dasar = \Illuminate\Support\Str::slug(pathinfo($berkas->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'foto-poi';
        $nama = $dasar . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6)) . '.' . $berkas->getClientOriginalExtension();

        $tujuan = public_path('uploads/poi');
        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0775, true);
        }

        $berkas->move($tujuan, $nama);

        return $nama;
    }

    /** Jadikan foto utama. */
    public function utama(PoiFoto $foto)
    {
        $this->izinkan('crudPoi');

        PoiFoto::where('poi_id', $foto->poi_id)->update(['utama' => false]);
        $foto->update(['utama' => true]);

        AuditService::catat('update', 'poi_foto', $foto->id, null, ['utama' => true]);

        return back()->with('success', "Foto \"{$foto->berkas}\" dijadikan foto utama.");
    }

    /** Hapus foto. */
    public function destroy(PoiFoto $foto)
    {
        $this->izinkan('crudPoi');

        $poiId = $foto->poi_id;
        $tadiUtama = $foto->utama;
        $berkas = $foto->berkas;

        $foto->delete();

        if ($tadiUtama) {
            $pengganti = PoiFoto::where('poi_id', $poiId)->orderBy('urutan')->first();
            $pengganti?->update(['utama' => true]);
        }

        AuditService::catat('delete', 'poi_foto', $foto->id, ['berkas' => $berkas], null);

        return back()->with('success', "Foto \"{$berkas}\" dihapus.");
    }
}
