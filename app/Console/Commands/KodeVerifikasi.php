<?php

namespace App\Console\Commands;

use App\Support\KodeLog;
use Illuminate\Console\Command;

/**
 * Menampilkan kode verifikasi email terakhir dari berkas log.
 *
 * Berguna saat MAIL_MAILER=log (mode pengembangan): email tidak benar-benar
 * dikirim, isinya hanya ditulis ke storage/logs/laravel.log. Perintah ini
 * membacanya supaya pendaftaran tetap bisa diuji tanpa SMTP.
 */
class KodeVerifikasi extends Command
{
    protected $signature = 'kode:verifikasi {surel? : Batasi ke alamat surel tertentu}';

    protected $description = 'Tampilkan kode verifikasi email terakhir dari storage/logs/laravel.log';

    public function handle(): int
    {
        $surel = $this->argument('surel');
        $terakhir = KodeLog::terakhir($surel);

        if ($terakhir === null) {
            $this->warn('Tidak ada kode verifikasi di log' . ($surel ? " untuk {$surel}" : '') . '.');
            $this->line('Pastikan MAIL_MAILER=log lalu daftarkan akun baru melalui /register.');
            return self::FAILURE;
        }

        $this->newLine();
        $this->line('  <options=bold>Kode Verifikasi Email Terakhir</>');
        $this->line('  ' . str_repeat('─', 46));
        $this->line('  Dikirim ke : ' . $terakhir['surel']);
        $this->line('  Waktu      : ' . ($terakhir['waktu'] ?: '-'));
        $this->line('  Kode       : <fg=green;options=bold>' . $terakhir['kode'] . '</>');
        $this->newLine();
        $this->line('  Masukkan kode itu di halaman /register/verifikasi.');
        $this->line('  Email ini hanya tercatat di log karena MAIL_MAILER=log.');
        $this->line('  Agar benar-benar masuk ke Gmail, lihat README bagian "Verifikasi email".');
        $this->newLine();

        return self::SUCCESS;
    }
}
