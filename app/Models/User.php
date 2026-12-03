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
        'pin',
        'google_id',
        'kode_verifikasi',
        'kode_kedaluwarsa_pada',
        'percobaan_verifikasi',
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
        'pin',
        'kode_verifikasi',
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
            'kode_kedaluwarsa_pada' => 'datetime',
            'password' => 'hashed',
            'pin' => 'hashed',
        ];
    }

    /** Apakah akun sudah memiliki PIN 2FA. */
    public function hasPin(): bool
    {
        return filled($this->pin);
    }

    /** Akun hasil pendaftaran yang belum memasukkan kode verifikasi email. */
    public function butuhVerifikasiEmail(): bool
    {
        // Menunggu verifikasi hanya bila akun memang belum aktif.
        // Kode yang tertinggal pada akun yang sudah aktif dianggap tidak berlaku,
        // supaya akun tidak terkunci dari kedua jalur login (sandi & Google).
        return ! $this->aktif && filled($this->kode_verifikasi);
    }

    /** Akun yang masuk lewat Google (tidak punya kata sandi lokal). */
    public function lewatGoogle(): bool
    {
        return filled($this->google_id);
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
