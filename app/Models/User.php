<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Tabel akun admin sesuai ERD MK-1: ADMIN_USER.
     *
     * @var string
     */
    protected $table = 'admin_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'surel',
        'password',
        'peran',
        'aktif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Surel dipakai Laravel untuk fitur reset kata sandi. */
    public function getEmailForPasswordReset(): string
    {
        return (string) $this->surel;
    }

    /** Label peran admin (CRUD ARAHIN §3). */
    public function labelPeran(): string
    {
        return \App\Support\Peran::label($this->peran);
    }

    /** Apakah pengguna berhak melakukan sebuah aksi. */
    public function boleh(string $aksi): bool
    {
        return \App\Support\Peran::boleh($this->peran, $aksi);
    }
}
