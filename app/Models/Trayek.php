<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Trayek & halte angkutan umum (CRUD ARAHIN §5 - tabel trayek). */
class Trayek extends Model
{
    protected $table = 'trayek';
    public $timestamps = false;

    protected $fillable = ['nama', 'moda', 'rute', 'tarif', 'jadwal'];
}
