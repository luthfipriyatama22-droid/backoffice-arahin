<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Profil kecepatan per kelas jalan (CRUD ARAHIN §5). */
class ProfilKecepatan extends Model
{
    protected $table = 'profil_kecepatan';
    public $timestamps = false;

    protected $fillable = ['kelas_jalan', 'label', 'km_per_jam', 'aktif'];

    protected $casts = ['aktif' => 'boolean', 'km_per_jam' => 'float'];
}
