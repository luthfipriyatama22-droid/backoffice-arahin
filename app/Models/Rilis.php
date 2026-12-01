<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Rilis dataset (CRUD ARAHIN §5 - tabel rilis). */
class Rilis extends Model
{
    protected $table = 'rilis';
    public $timestamps = false;

    protected $fillable = [
        'versi', 'changelog', 'area_ids', 'jumlah_poi', 'jumlah_area', 'ukuran_byte',
        'hash_mapdata', 'status', 'dibuat_oleh', 'dibuat_pada', 'diaktifkan_pada',
    ];

    protected $casts = [
        'versi' => 'integer',
        'area_ids' => 'array',
        'dibuat_pada' => 'datetime',
        'diaktifkan_pada' => 'datetime',
    ];

    /** Area offline yang ikut dalam rilis ini (dari kolom JSON area_ids). */
    public function area()
    {
        return AreaOffline::whereIn('id', $this->area_ids ?? [])->get();
    }

    /** Rilis yang sedang aktif (hanya boleh satu). */
    public static function aktif(): ?Rilis
    {
        return static::where('status', 'aktif')->orderByDesc('versi')->first();
    }
}
