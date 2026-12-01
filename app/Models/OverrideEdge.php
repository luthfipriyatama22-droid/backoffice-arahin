<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Override graf jalan (CRUD ARAHIN §5 - tabel override_edge). */
class OverrideEdge extends Model
{
    protected $table = 'override_edge';
    public $timestamps = false;

    protected $fillable = [
        'segmen', 'lat1', 'lon1', 'lat2', 'lon2', 'tipe', 'moda', 'alasan', 'berlaku',
    ];

    protected $casts = [
        'lat1' => 'float', 'lon1' => 'float', 'lat2' => 'float', 'lon2' => 'float',
    ];
}
