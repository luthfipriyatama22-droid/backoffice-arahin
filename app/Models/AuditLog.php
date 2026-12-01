<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Audit log (CRUD ARAHIN §5 - tabel audit_log). Append-only. */
class AuditLog extends Model
{
    protected $table = 'audit_log';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'admin_nama', 'peran', 'aksi', 'entitas', 'entitas_id',
        'nilai_lama', 'nilai_baru', 'alamat_ip', 'waktu',
    ];

    protected $casts = ['waktu' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
