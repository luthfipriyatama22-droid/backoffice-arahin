<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Membaca kode verifikasi email yang tercatat di storage/logs/laravel.log.
 *
 * Dipakai saat MAIL_MAILER=log (pengembangan): email tidak benar-benar dikirim,
 * isinya hanya ditulis ke log. Dipakai oleh perintah `php artisan kode:verifikasi`
 * dan oleh halaman /register/verifikasi supaya pendaftaran tetap bisa diselesaikan.
 */
class KodeLog
{
    /** Apakah pengiriman email sedang dalam mode log (tidak dikirim sungguhan). */
    public static function modeLog(): bool
    {
        return config('mail.default') === 'log';
    }

    /**
     * Kode verifikasi terakhir yang tercatat di log.
     *
     * @return array{surel: string, kode: string, waktu: string}|null
     */
    public static function terakhir(?string $surel = null): ?array
    {
        $berkas = storage_path('logs/laravel.log');

        if (! File::exists($berkas)) {
            return null;
        }

        $baris = preg_split("/\r\n|\n|\r/", (string) File::get($berkas));
        $cocok = null;

        foreach ($baris as $i => $isi) {
            if (! str_starts_with(trim($isi), 'To: ')) {
                continue;
            }

            $tujuan = trim(substr(trim($isi), 4));

            if ($surel && strcasecmp($surel, $tujuan) !== 0) {
                continue;
            }

            $kode = self::cariKode($baris, $i);

            if ($kode === null) {
                continue;
            }

            $cocok = [
                'surel' => $tujuan,
                'kode'  => $kode,
                'waktu' => self::cariWaktu($baris, $i),
            ];
        }

        return $cocok;
    }

    /** Cari 6 digit kode pada blok email yang dimulai di indeks $mulai. */
    private static function cariKode(array $baris, int $mulai): ?string
    {
        $batas = min($mulai + 200, count($baris));

        for ($j = $mulai; $j < $batas; $j++) {
            if (preg_match('/letter-spacing:0\.42em[^>]*>\s*(\d{6})\b/', $baris[$j], $m)
                || preg_match('/>\s*(\d{6})\s*</', $baris[$j], $m)) {
                return $m[1];
            }
        }

        return null;
    }

    /** Ambil stempel waktu blok log (mis. 2026-12-03 02:06:53). */
    private static function cariWaktu(array $baris, int $mulai): string
    {
        for ($k = $mulai; $k >= 0 && $k > $mulai - 40; $k--) {
            if (preg_match('/^\[([^\]]+)\]/', $baris[$k], $w)) {
                return $w[1];
            }
        }

        return '';
    }
}
