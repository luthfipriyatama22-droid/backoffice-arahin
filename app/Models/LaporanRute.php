<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Laporan rute salah (CRUD ARAHIN §5 - tabel laporan_rute). */
class LaporanRute extends Model
{
    protected $table = 'laporan_rute';
    public $timestamps = false;

    protected $fillable = [
        'titik_awal', 'titik_tujuan', 'jenis', 'catatan',
        'status', 'tindakan', 'dilaporkan_pada', 'ditutup_pada',
    ];

    protected $casts = ['dilaporkan_pada' => 'datetime', 'ditutup_pada' => 'datetime'];
}
