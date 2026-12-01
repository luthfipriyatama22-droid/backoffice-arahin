<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Area offline .pmtiles (CRUD ARAHIN §5 - tabel area_offline). */
class AreaOffline extends Model
{
    protected $table = 'area_offline';
    public $timestamps = false;

    protected $fillable = [
        'nama', 'bbox', 'maxzoom', 'ukuran_byte', 'ukuran_label',
        'berkas', 'url', 'perlu_update', 'aktif',
    ];

    protected $casts = [
        'perlu_update' => 'boolean',
        'aktif'        => 'boolean',
        'maxzoom'      => 'integer',
    ];
}
