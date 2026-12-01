<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Rincian isi rilis (CRUD ARAHIN §5 - tabel rilis_item). */
class RilisItem extends Model
{
    protected $table = 'rilis_item';
    public $timestamps = false;

    protected $fillable = ['rilis_id', 'aksi', 'entitas', 'entitas_id', 'ringkasan'];

    public function rilis()
    {
        return $this->belongsTo(Rilis::class, 'rilis_id');
    }
}
