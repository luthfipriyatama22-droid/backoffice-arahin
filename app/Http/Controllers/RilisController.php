<?php

namespace App\Http\Controllers;

use App\Models\AreaOffline;
use App\Models\Poi;
use App\Models\Rilis;
use App\Models\RilisItem;
use App\Services\AuditService;
use App\Support\Geo;
use Illuminate\Http\Request;

/** Rilis dataset: draf -> aktif -> ditarik + rollback (CRUD ARAHIN §6.4). */
class RilisController extends Controller
{
    /** Layar Rilis Dataset vN + pemeriksaan pra-rilis. */
    public function index()
    {
        $terbit = Poi::aktif()->where('status', 'published')->with('fotos')->get();

        $tanpaFoto = $terbit->filter(fn ($p) => $p->fotos->isEmpty());
        $luarBbox = $terbit->filter(fn ($p) => ! $p->dalamBbox());

        return view('arahin.rilis', [
            'rilis'      => Rilis::with('items')->orderByDesc('versi')->get(),
            'aktif'      => Rilis::aktif(),
            'jumlahTerbit' => $terbit->count(),
            'tanpaFoto'  => $tanpaFoto,
            'luarBbox'   => $luarBbox,
            'lolos'      => $terbit->isNotEmpty() && $tanpaFoto->isEmpty() && $luarBbox->isEmpty(),
        ]);
    }

    /** Buat & terbitkan rilis baru (setelah lolos pemeriksaan otomatis). */
    public function store(Request $request)
    {
        $this->izinkan('publishRilis');

        $request->validate(['catatan' => 'required|string|min:10']);

        $terbit = Poi::aktif()->where('status', 'published')->with('fotos')->get();

        if ($terbit->isEmpty()) {
            return back()->with('error', 'Gagal: tidak ada POI published. Rilis tanpa POI published ditolak.');
        }

        $tanpaFoto = $terbit->filter(fn ($p) => $p->fotos->isEmpty());

        if ($tanpaFoto->isNotEmpty()) {
            return back()->with('error', 'Gagal: POI berikut belum punya foto -> ' . $tanpaFoto->pluck('nama')->implode(', '));
        }

        $luarBbox = $terbit->filter(fn ($p) => ! $p->dalamBbox());

        if ($luarBbox->isNotEmpty()) {
            return back()->with('error', 'Gagal: POI berikut di luar BBox -> ' . $luarBbox->pluck('nama')->implode(', '));
        }

        $versi = (int) (Rilis::max('versi') ?? 0) + 1;

        // Sidik jari isi rilis (kanonik).
        $kanonik = $terbit->map(fn ($p) => "{$p->id}|{$p->nama}|{$p->lat},{$p->lon}")->implode("\n");

        $rilis = Rilis::create([
            'versi'           => $versi,
            'catatan'         => $request->string('catatan')->toString(),
            'jumlah_poi'      => $terbit->count(),
            'jumlah_area'     => AreaOffline::count(),
            'ukuran_byte'     => strlen($kanonik) * 1024,
            'hash_mapdata'    => 'sha256:' . substr(hash('sha256', $kanonik), 0, 16) . '...',
            'status'          => 'draf',
            'dibuat_oleh'     => auth()->user()->name,
            'dibuat_pada'     => now(),
        ]);

        foreach ($terbit as $p) {
            RilisItem::create([
                'rilis_id'   => $rilis->id,
                'aksi'       => 'tambah',
                'entitas'    => 'poi',
                'entitas_id' => $p->id,
                'ringkasan'  => "{$p->nama} (" . ($p->kategori?->nama ?? 'Tanpa Kategori') . ")",
            ]);
        }

        foreach (AreaOffline::all() as $a) {
            RilisItem::create([
                'rilis_id'  => $rilis->id,
                'aksi'      => 'ubah',
                'entitas'   => 'area_offline',
                'entitas_id'=> $a->id,
                'ringkasan' => "{$a->berkas} ({$a->ukuran_label})",
            ]);
        }

        // Terbitkan: rilis aktif sebelumnya ditandai ditarik.
        Rilis::where('status', 'aktif')->update(['status' => 'ditarik']);
        $rilis->update(['status' => 'aktif', 'diaktifkan_pada' => now()]);

        AuditService::catat('publish', 'rilis', $rilis->id, ['status' => 'draf'], ['status' => 'aktif', 'versi' => $versi]);

        return back()->with('success', "Rilis Dataset v{$versi} berhasil diterbitkan!");
    }

    /** Rollback ke rilis versi tertentu (hanya superadmin). */
    public function rollback(Rilis $rilis)
    {
        $this->izinkan('rollbackRilis');

        $aktif = Rilis::aktif();

        if ($aktif && $aktif->id === $rilis->id) {
            return back()->with('error', 'Rilis ini sudah aktif.');
        }

        Rilis::where('status', 'aktif')->update(['status' => 'ditarik']);
        $rilis->update(['status' => 'aktif', 'diaktifkan_pada' => now()]);

        AuditService::catat('rollback', 'rilis', $rilis->id,
            ['aktif' => $aktif?->versi],
            ['aktif' => $rilis->versi]);

        return back()->with('success', "Rollback berhasil! Rilis v{$rilis->versi} kembali aktif.");
    }

    /** Unduh artefak rilis (mapdata.db hasil rakitan POI published). */
    public function unduh(Rilis $rilis)
    {
        $terbit = Poi::aktif()->where('status', 'published')->get(['id', 'nama', 'kategori_id', 'lat', 'lon']);

        $isi = [
            'rilis'   => "v{$rilis->versi}",
            'catatan' => $rilis->catatan,
            'hash'    => $rilis->hash_mapdata,
            'attribution' => '© OpenStreetMap contributors',
            'poi'     => $terbit->toArray(),
        ];

        AuditService::catat('update', 'rilis', $rilis->id, null, ['aksi' => 'unduh_artefak']);

        return response()->json($isi, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ->header('Content-Disposition', "attachment; filename=\"mapdata_v{$rilis->versi}.json\"");
    }
}
