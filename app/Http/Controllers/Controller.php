<?php

namespace App\Http\Controllers;

use App\Support\Peran;

abstract class Controller
{
    /**
     * Memastikan pengguna yang sedang masuk berhak melakukan sebuah aksi (RBAC §3).
     * Bila tidak berhak, permintaan ditolak dengan pesan yang jelas.
     */
    protected function izinkan(string $aksi): void
    {
        abort_unless(
            Peran::boleh(auth()->user()?->peran, $aksi),
            403,
            'Peran Anda tidak memiliki hak akses untuk aksi ini.'
        );
    }
}
