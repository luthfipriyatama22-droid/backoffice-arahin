<?php

namespace App\Support;

/**
 * Peran admin & hak aksesnya (CRUD ARAHIN §3).
 * Dipakai untuk menampilkan menu dan menolak aksi yang tidak berhak.
 */
class Peran
{
    public const SUPERADMIN = 'superadmin';
    public const EDITOR = 'editor';
    public const VERIFIKATOR = 'verifikator';
    public const OPERATOR = 'operator';

    /** Peta hak akses tiap peran. */
    public const HAK = [
        'superadmin' => [
            'label'             => 'Superadmin',
            'crudPoi'           => true,
            'crudKategori'      => true,
            'moderasi'          => true,
            'kalibrasiOverride' => true,
            'publishRilis'      => true,
            'rollbackRilis'     => true,
            'crudAdmin'         => true,
        ],
        'editor' => [
            'label'             => 'Editor Data',
            'crudPoi'           => true,
            'crudKategori'      => true,
            'moderasi'          => false,
            'kalibrasiOverride' => false,
            'publishRilis'      => false,
            'rollbackRilis'     => false,
            'crudAdmin'         => false,
        ],
        'verifikator' => [
            'label'             => 'Verifikator',
            'crudPoi'           => false,
            'crudKategori'      => false,
            'moderasi'          => true,
            'kalibrasiOverride' => false,
            'publishRilis'      => false,
            'rollbackRilis'     => false,
            'crudAdmin'         => false,
        ],
        'operator' => [
            'label'             => 'Operator Rilis',
            'crudPoi'           => false,
            'crudKategori'      => false,
            'moderasi'          => false,
            'kalibrasiOverride' => true,
            'publishRilis'      => true,
            'rollbackRilis'     => false,
            'crudAdmin'         => false,
        ],
    ];

    /** Daftar semua peran. */
    public static function semua(): array
    {
        return array_keys(self::HAK);
    }

    /** Label peran untuk tampilan. */
    public static function label(?string $peran): string
    {
        return self::HAK[$peran]['label'] ?? 'Tidak diketahui';
    }

    /** Apakah sebuah peran boleh melakukan aksi tertentu. */
    public static function boleh(?string $peran, string $aksi): bool
    {
        return (bool) (self::HAK[$peran][$aksi] ?? false);
    }
}
