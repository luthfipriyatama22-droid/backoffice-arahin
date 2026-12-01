<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Foto POI (CRUD ARAHIN §5 - tabel poi_foto). */
class PoiFoto extends Model
{
    protected $table = 'poi_foto';
    public $timestamps = false;

    protected $fillable = ['poi_id', 'berkas', 'lebar', 'tinggi', 'atribusi', 'utama', 'urutan'];

    protected $casts = ['utama' => 'boolean', 'urutan' => 'integer'];

    public function poi()
    {
        return $this->belongsTo(Poi::class, 'poi_id');
    }
}
