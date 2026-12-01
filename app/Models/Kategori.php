<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Kategori POI (CRUD ARAHIN §5 - tabel kategori). */
class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;

    protected $fillable = ['nama', 'grup', 'ikon', 'warna', 'urutan', 'osm_tag', 'aktif'];

    protected $casts = ['aktif' => 'boolean', 'urutan' => 'integer'];

    public function pois()
    {
        return $this->hasMany(Poi::class, 'kategori_id');
    }

    /** Jumlah POI aktif yang memakai kategori ini. */
    public function jumlahPoiAktif(): int
    {
        return $this->pois()->whereNull('dihapus_pada')->count();
    }
}
