<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Rilis dataset (CRUD ARAHIN §5 - tabel rilis). */
class Rilis extends Model
{
    protected $table = 'rilis';
    public $timestamps = false;

    protected $fillable = [
        'versi', 'catatan', 'jumlah_poi', 'jumlah_area', 'ukuran_byte',
        'hash_mapdata', 'status', 'dibuat_oleh', 'dibuat_pada', 'diaktifkan_pada',
    ];

    protected $casts = [
        'versi' => 'integer',
        'dibuat_pada' => 'datetime',
        'diaktifkan_pada' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(RilisItem::class, 'rilis_id')->orderBy('id');
    }

    /** Rilis yang sedang aktif (hanya boleh satu). */
    public static function aktif(): ?Rilis
    {
        return static::where('status', 'aktif')->orderByDesc('versi')->first();
    }
}
