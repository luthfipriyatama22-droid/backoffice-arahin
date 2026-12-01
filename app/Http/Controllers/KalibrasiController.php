<?php

namespace App\Http\Controllers;

use App\Models\OverrideEdge;
use App\Models\Pengaturan;
use App\Services\AuditService;
use App\Support\Geo;
use Illuminate\Http\Request;

/** Kalibrasi rute & override graf (CRUD ARAHIN §6.6, §6.7). */
class KalibrasiController extends Controller
{
    /** Layar kalibrasi: profil kecepatan, uji rute A->B, override graf. */
    public function index()
    {
        $rute = Pengaturan::kelompok('rute');

        $asal = [
            'nama' => 'Stasiun Purwokerto',
            'lat'  => (float) ($rute['uji_asal_lat'] ?? -7.4192),
            'lon'  => (float) ($rute['uji_asal_lon'] ?? 109.2220),
        ];
        $tujuan = [
            'nama' => 'Lokawisata Baturraden',
            'lat'  => (float) ($rute['uji_tujuan_lat'] ?? -7.3150),
            'lon'  => (float) ($rute['uji_tujuan_lon'] ?? 109.2289),
        ];

        $primary = Pengaturan::kmPerJam('primary') ?: 40;
        $pengali = (float) ($rute['pengali_jam_sibuk'] ?? 1);

        $jarak = round(Geo::jarakMeter($asal['lat'], $asal['lon'], $tujuan['lat'], $tujuan['lon']) / 1000, 1);
        $menit = max(1, (int) round(($jarak / $primary) * 60 * $pengali));

        return view('arahin.kalibrasi', [
            'profil'   => Pengaturan::profilKecepatan(),
            'rute'     => $rute,
            'override' => OverrideEdge::orderBy('id')->get(),
            'uji'      => ['asal' => $asal, 'tujuan' => $tujuan, 'jarak' => $jarak, 'menit' => $menit],
        ]);
    }

    /** Ubah kecepatan sebuah kelas jalan (validasi > 0). */
    public function updateKecepatan(Request $request, string $kelas)
    {
        $this->izinkan('kalibrasiOverride');

        $data = $request->validate(['km_per_jam' => 'required|numeric|gt:0|max:120']);

        $lama = Pengaturan::kmPerJam($kelas);
        Pengaturan::simpanKecepatan($kelas, (float) $data['km_per_jam']);

        AuditService::catat('update', 'pengaturan', null,
            ['kelas_jalan' => $kelas, 'km_per_jam' => $lama],
            ['kelas_jalan' => $kelas, 'km_per_jam' => (float) $data['km_per_jam']]);

        return back()->with('success', "Kecepatan {$kelas} diperbarui ke {$data['km_per_jam']} km/j.");
    }

    /** Ubah pengaturan rute (detour, penalti belok, pengali jam sibuk). */
    public function updateRute(Request $request)
    {
        $this->izinkan('kalibrasiOverride');

        $data = $request->validate([
            'batas_detour_menit'  => 'required|numeric|gt:0',
            'penalti_belok_detik' => 'required|numeric|gt:0',
            'pengali_jam_sibuk'   => 'required|numeric|gt:0',
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai, 'rute');
        }

        AuditService::catat('update', 'pengaturan', null, null, $data);

        return back()->with('success', 'Pengaturan kalibrasi rute diperbarui.');
    }

    /** Uji simulasi rute A -> B. */
    public function ujiRute(Request $request)
    {
        $data = $request->validate([
            'asal_lat'   => 'required|numeric',
            'asal_lon'   => 'required|numeric',
            'tujuan_lat' => 'required|numeric',
            'tujuan_lon' => 'required|numeric',
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::simpan('uji_' . $kunci, $nilai, 'rute');
        }

        return back()->with('success', 'Simulasi rute diperbarui.');
    }

    /** Tambah override graf. */
    public function storeOverride(Request $request)
    {
        $this->izinkan('kalibrasiOverride');

        $data = $request->validate([
            'segmen'  => 'required|string|max:200',
            'lat1'    => 'required|numeric',
            'lon1'    => 'required|numeric',
            'lat2'    => 'required|numeric',
            'lon2'    => 'required|numeric',
            'tipe'    => 'required|in:tutup,larang_moda,paksa_arah',
            'moda'    => 'nullable|in:mobil,motor,kaki,semua',
            'alasan'  => 'nullable|string|max:300',
            'berlaku' => 'nullable|string|max:80',
        ]);

        $ov = OverrideEdge::create($data);

        AuditService::catat('create', 'override_edge', $ov->id, null, ['segmen' => $ov->segmen, 'tipe' => $ov->tipe]);

        return back()->with('success', "Override \"{$ov->segmen}\" ditambahkan.");
    }

    /** Hapus override graf. */
    public function destroyOverride(OverrideEdge $override)
    {
        $this->izinkan('kalibrasiOverride');

        $segmen = $override->segmen;
        $override->delete();

        AuditService::catat('delete', 'override_edge', $override->id, ['segmen' => $segmen], null);

        return back()->with('success', "Override \"{$segmen}\" dihapus.");
    }
}
