<?php

namespace App\Http\Controllers;

use App\Models\AreaOffline;
use App\Models\Poi;
use App\Models\UsulanPoi;
use App\Services\AuditService;
use App\Support\Geo;
use Illuminate\Support\Str;

/** Moderasi usulan POI dari pengguna (CRUD ARAHIN §6.8). */
class UsulanPoiController extends Controller
{
    public function index()
    {
        return view('arahin.moderasi', [
            'usulan' => UsulanPoi::with('kategori')->orderBy('id')->get(),
        ]);
    }

    /** Setujui usulan -> POI baru berstatus draft. */
    public function setujui(UsulanPoi $usulan)
    {
        $this->izinkan('moderasi');

        if ($usulan->status === 'disetujui') {
            return back()->with('error', 'Usulan ini sudah disetujui.');
        }

        if ($usulan->lat === null || $usulan->lon === null) {
            return back()->with('error', 'Usulan belum punya koordinat.');
        }

        if (! Geo::dalamBbox($usulan->lat, $usulan->lon)) {
            return back()->with('error', 'Koordinat usulan berada di luar BBox area offline.');
        }

        $kategoriId = $usulan->kategori_id ?? \App\Models\Kategori::orderBy('urutan')->value('id');

        $poi = Poi::create([
            'nama'        => $usulan->nama,
            'slug'        => $this->slugUnik($usulan->nama),
            'kategori_id' => $kategoriId,
            'deskripsi'   => $usulan->catatan,
            'lat'         => $usulan->lat,
            'lon'         => $usulan->lon,
            'jam_buka'    => '08:00 – 21:00',
            'rentang_harga' => 'sedang',
            'fasilitas'   => ['parkir'],
            'rating_awal' => 4.6,
            'status'      => 'draft',
            'sumber'      => 'usulan_pengguna',
            'dibuat_oleh' => auth()->id(),
            'dibuat_pada' => now(),
            'diubah_oleh' => auth()->id(),
            'diubah_pada' => now(),
        ]);

        if ($usulan->foto_berkas) {
            \App\Models\PoiFoto::create([
                'poi_id'   => $poi->id,
                'berkas'   => $usulan->foto_berkas,
                'atribusi' => 'Usulan Pengguna',
                'utama'    => true,
                'urutan'   => 1,
            ]);
        }

        $usulan->update([
            'status'           => 'disetujui',
            'diputuskan_oleh'  => auth()->id(),
            'diputuskan_pada'  => now(),
            'poi_id_hasil'     => $poi->id,
        ]);

        AuditService::catat('create', 'usulan_poi', $usulan->id,
            ['status' => 'baru'], ['status' => 'disetujui', 'poi_id' => $poi->id]);

        return back()->with('success', "Usulan \"{$usulan->nama}\" disetujui → POI draft #{$poi->id} dibuat.");
    }

    /** Tolak usulan. */
    public function tolak(UsulanPoi $usulan)
    {
        $this->izinkan('moderasi');

        $usulan->update([
            'status'          => 'ditolak',
            'diputuskan_oleh' => auth()->id(),
            'diputuskan_pada' => now(),
        ]);

        AuditService::catat('update', 'usulan_poi', $usulan->id, ['status' => 'baru'], ['status' => 'ditolak']);

        return back()->with('success', "Usulan \"{$usulan->nama}\" ditolak.");
    }

    /** Slug unik untuk POI hasil usulan. */
    private function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'poi';
        $slug = $dasar;
        $n = 1;

        while (Poi::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . ++$n;
        }

        return $slug;
    }
}
