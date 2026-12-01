<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Usulan POI dari pengguna (CRUD ARAHIN §5 - tabel usulan_poi). */
class UsulanPoi extends Model
{
    protected $table = 'usulan_poi';
    public $timestamps = false;

    protected $fillable = [
        'nama', 'kategori_id', 'lat', 'lon', 'catatan', 'foto_berkas',
        'pengaju', 'status', 'diputuskan_oleh', 'diputuskan_pada', 'poi_id_hasil',
    ];

    protected $casts = ['lat' => 'float', 'lon' => 'float', 'diputuskan_pada' => 'datetime'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
