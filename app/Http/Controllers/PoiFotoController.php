<?php

namespace App\Http\Controllers;

use App\Models\Poi;
use App\Models\PoiFoto;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** CRUD foto POI (CRUD ARAHIN §6.3). */
class PoiFotoController extends Controller
{
    /** Tambah foto ke sebuah POI. */
    public function store(Request $request, Poi $poi)
    {
        $this->izinkan('crudPoi');

        $data = $request->validate([
            'berkas'   => 'required|string|max:255',
            'atribusi' => 'nullable|string|max:255',
        ]);

        $pertama = $poi->fotos()->count() === 0;

        $foto = PoiFoto::create([
            'poi_id'   => $poi->id,
            'berkas'   => $data['berkas'],
            'atribusi' => $data['atribusi'] ?? null,
            'utama'    => $pertama,
            'urutan'   => $poi->fotos()->count() + 1,
            'lebar'    => 1200,
            'tinggi'   => 900,
        ]);

        AuditService::catat('update', 'poi_foto', $foto->id, null, ['poi_id' => $poi->id, 'berkas' => $foto->berkas]);

        return back()->with('success', "Foto \"{$foto->berkas}\" ditambahkan.");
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
