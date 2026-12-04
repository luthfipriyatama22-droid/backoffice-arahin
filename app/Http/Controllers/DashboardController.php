<?php

namespace App\Http\Controllers;

use App\Models\AreaOffline;
use App\Models\AuditLog;
use App\Models\Kategori;
use App\Models\LaporanRute;
use App\Models\Poi;
use App\Models\Rilis;
use App\Models\UsulanPoi;
use App\Support\Geo;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Layar Ringkasan (CRUD ARAHIN §10). */
    public function index()
    {
        $pois = Poi::aktif()->with(['kategori', 'fotos'])->get();
        $tanpaGabung = $pois->where('status', '!=', 'merged');

        return view('arahin.ringkasan', [
            'totalPoi'      => $pois->count(),
            'published'     => $pois->where('status', 'published')->count(),
            'draft'         => $pois->where('status', 'draft')->count(),
            'merged'        => $pois->where('status', 'merged')->count(),
            'kategori'      => Kategori::orderBy('urutan')->get(),
            'poiPerKategori'=> $tanpaGabung->groupBy('kategori_id')->map->count(),
            'dasarSebaran'  => $tanpaGabung->count(),
            'aktifRilis'    => Rilis::aktif(),
            'laporanTerbuka'=> LaporanRute::whereIn('status', ['baru', 'diproses'])->count(),
            'areaOffline'   => AreaOffline::orderBy('id')->get(),
            'auditTerbaru'  => AuditLog::orderByDesc('waktu')->limit(3)->get(),
        ]);
    }

    /** Layar Peta Sebaran POI & validasi BBox. */
    public function peta()
    {
        $pois = Poi::aktif()->where('status', '!=', 'merged')->with(['kategori', 'fotos'])->get();

        return view('arahin.peta', [
            'pois' => $pois->map(function (Poi $p) {
                $dup = $p->duplikatTerdekat();

                return [
                    'poi'    => $p,
                    'dalam'  => $p->dalamBbox(),
                    'dup'    => $dup,
                ];
            }),
        ]);
    }
}
