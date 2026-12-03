<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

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
        $berkas = storage_path('logs/laravel.log');

        if (! File::exists($berkas)) {
            $this->error('Berkas log belum ada: ' . $berkas);
            return self::FAILURE;
        }

        $baris = preg_split("/\r\n|\n|\r/", (string) File::get($berkas));
        $saring = $this->argument('surel');
        $hasil = [];

        foreach ($baris as $i => $isi) {
            if (! str_starts_with(trim($isi), 'To: ')) {
                continue;
            }

            $surel = trim(substr(trim($isi), 4));
            if ($saring && strcasecmp($saring, $surel) !== 0) {
                continue;
            }

            $kode = null;
            for ($j = $i; $j < min($i + 200, count($baris)); $j++) {
                if (preg_match('/letter-spacing:0\.42em[^>]*>\s*(\d{6})\b/', $baris[$j], $m)
                    || preg_match('/>\s*(\d{6})\s*</', $baris[$j], $m)) {
                    $kode = $m[1];
                    break;
                }
            }

            if ($kode === null) {
                continue;
            }

            $waktu = '';
            for ($k = $i; $k >= 0 && $k > $i - 40; $k--) {
                if (preg_match('/^\[([^\]]+)\]/', $baris[$k], $w)) {
                    $waktu = $w[1];
                    break;
                }
            }

            $hasil[] = ['surel' => $surel, 'kode' => $kode, 'waktu' => $waktu];
        }

        if ($hasil === []) {
            $this->warn('Tidak ada kode verifikasi di log' . ($saring ? " untuk {$saring}" : '') . '.');
            $this->line('Pastikan MAIL_MAILER=log lalu daftarkan akun baru melalui /register.');
            return self::FAILURE;
        }

        $terakhir = end($hasil);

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
