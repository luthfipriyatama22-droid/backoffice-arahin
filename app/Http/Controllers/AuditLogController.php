<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Audit log (CRUD ARAHIN §11). Append-only. */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $q = AuditLog::query();

        if ($entitas = $request->string('entitas')->toString()) {
            $q->where('entitas', $entitas);
        }

        return view('arahin.audit', [
            'log'         => $q->orderByDesc('waktu')->limit(200)->get(),
            'entitasList' => AuditLog::query()->distinct()->pluck('entitas')->sort()->values(),
            'filter'      => ['entitas' => $request->string('entitas')->toString()],
        ]);
    }

    /** Ekspor audit log ke CSV. */
    public function ekspor(): StreamedResponse
    {
        $nama = 'audit_log_arahin_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () {
            $keluar = fopen('php://output', 'w');
            fputcsv($keluar, ['waktu', 'admin', 'peran', 'aksi', 'entitas', 'entitas_id', 'nilai_lama', 'nilai_baru', 'ip']);

            foreach (AuditLog::orderByDesc('waktu')->get() as $l) {
                fputcsv($keluar, [
                    optional($l->waktu)->format('Y-m-d H:i:s'),
                    $l->admin_nama, $l->peran, $l->aksi, $l->entitas, $l->entitas_id,
                    $l->nilai_lama, $l->nilai_baru, $l->alamat_ip,
                ]);
            }

            fclose($keluar);
        }, $nama, ['Content-Type' => 'text/csv']);
    }
}
