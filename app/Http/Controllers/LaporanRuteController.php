<?php

namespace App\Http\Controllers;

use App\Models\LaporanRute;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** Laporan rute salah (CRUD ARAHIN §6.9). */
class LaporanRuteController extends Controller
{
    public function index()
    {
        return view('arahin.laporan', [
            'laporan' => LaporanRute::orderByDesc('id')->get(),
        ]);
    }

    /** Ubah status & tindakan laporan. */
    public function tindak(Request $request, LaporanRute $laporan)
    {
        $this->izinkan('moderasi');

        $data = $request->validate([
            'status'   => 'required|in:baru,diproses,selesai,diabaikan',
            'tindakan' => 'nullable|in:override,perbaikan_poi,kirim_ke_osm',
        ]);

        $lama = ['status' => $laporan->status, 'tindakan' => $laporan->tindakan];

        $laporan->status = $data['status'];

        if (! empty($data['tindakan'])) {
            $laporan->tindakan = $data['tindakan'];
        }

        if (in_array($data['status'], ['selesai', 'diabaikan'], true)) {
            $laporan->ditutup_pada = now();
        }

        $laporan->save();

        AuditService::catat('update', 'laporan_rute', $laporan->id, $lama,
            ['status' => $laporan->status, 'tindakan' => $laporan->tindakan]);

        return back()->with('success', "Laporan #{$laporan->id} diperbarui menjadi \"{$laporan->status}\".");
    }
}
