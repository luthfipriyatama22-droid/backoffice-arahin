<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pengaturan aplikasi pengguna (kunci-nilai) - CRUD ARAHIN §5. */
class PengaturanApp extends Model
{
    protected $table = 'pengaturan_app';
    protected $primaryKey = 'kunci';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['kunci', 'nilai'];

    /** Ambil nilai pengaturan (dengan nilai bawaan). */
    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        return static::find($kunci)?->nilai ?? $default;
    }

    /** Simpan nilai pengaturan. */
    public static function simpan(string $kunci, mixed $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
    }
}
