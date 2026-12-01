<?php

namespace App\Http\Controllers;

use App\Models\AreaOffline;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** Area offline .pmtiles (CRUD ARAHIN §6.5). */
class AreaOfflineController extends Controller
{
    public function index()
    {
        return view('arahin.offline', [
            'area' => AreaOffline::orderBy('id')->get(),
        ]);
    }

    /** Tambah area offline. */
    public function store(Request $request)
    {
        $this->izinkan('publishRilis');

        $data = $request->validate([
            'nama'        => 'required|string|max:160',
            'bbox'        => 'required|string|max:120',
            'maxzoom'     => 'required|integer|min:1|max:20',
            'berkas'      => 'required|string|max:200',
            'ukuran_label'=> 'nullable|string|max:40',
            'url'         => 'nullable|string|max:255',
        ]);

        $data['perlu_update'] = true;
        $data['aktif'] = true;

        $area = AreaOffline::create($data);

        AuditService::catat('create', 'area_offline', $area->id, null, ['nama' => $area->nama]);

        return back()->with('success', "Area \"{$area->nama}\" ditambahkan (perlu potong ulang).");
    }

    /** Tandai sudah dipotong ulang. */
    public function potong(AreaOffline $area)
    {
        $this->izinkan('publishRilis');

        $area->update(['perlu_update' => false]);

        AuditService::catat('update', 'area_offline', $area->id, ['perlu_update' => true], ['perlu_update' => false]);

        return back()->with('success', "Pemotongan ulang {$area->berkas} selesai.");
    }
}
