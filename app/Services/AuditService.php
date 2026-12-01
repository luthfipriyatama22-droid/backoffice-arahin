<?php

namespace App\Services;

use App\Models\AuditLog;

/**
 * Pencatat audit log (CRUD ARAHIN §11).
 * Setiap perubahan wajib tercatat: admin, aksi, entitas, nilai lama & baru.
 */
class AuditService
{
    public static function catat(
        string $aksi,
        string $entitas,
        ?int $entitasId = null,
        mixed $nilaiLama = null,
        mixed $nilaiBaru = null
    ): void {
        $user = auth()->user();

        AuditLog::create([
            'user_id'    => $user?->id,
            'admin_nama' => $user?->name,
            'peran'      => $user?->peran,
            'aksi'       => $aksi,
            'entitas'    => $entitas,
            'entitas_id' => $entitasId,
            'nilai_lama' => $nilaiLama === null ? null : json_encode($nilaiLama, JSON_UNESCAPED_UNICODE),
            'nilai_baru' => $nilaiBaru === null ? null : json_encode($nilaiBaru, JSON_UNESCAPED_UNICODE),
            'alamat_ip'  => request()->ip(),
            'waktu'      => now(),
        ]);
    }
}
