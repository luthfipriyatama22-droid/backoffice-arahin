<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Menampilkan status konfigurasi login Google beserta Redirect URI
 * yang harus didaftarkan di Google Cloud Console.
 *
 *   php artisan google:cek
 */
class CekGoogleOauth extends Command
{
    protected $signature = 'google:cek';

    protected $description = 'Menampilkan status konfigurasi login Google (OAuth 2.0) dan Redirect URI yang harus didaftarkan';

    public function handle(): int
    {
        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');
        $redirect = (string) (config('services.google.redirect') ?: route('auth.google.callback'));

        $this->newLine();
        $this->line('  <options=bold>Status Login Google (OAuth 2.0)</>');
        $this->line('  ' . str_repeat('─', 58));
        $this->line('  GOOGLE_CLIENT_ID     : ' . ($clientId !== '' ? 'terisi (' . strlen($clientId) . ' karakter)' : '<fg=red>KOSONG</>'));
        $this->line('  GOOGLE_CLIENT_SECRET : ' . ($clientSecret !== '' ? 'terisi (' . strlen($clientSecret) . ' karakter)' : '<fg=red>KOSONG</>'));
        $this->line('  Redirect URI         : ' . $redirect);
        $this->line('  Status               : ' . ($clientId !== '' && $clientSecret !== ''
            ? '<fg=green>SIAP</>'
            : '<fg=yellow>BELUM AKTIF</>'));
        $this->newLine();

        if ($clientId === '' || $clientSecret === '') {
            $this->warn('Langkah perbaikan:');
            $this->line('  1. Buat OAuth Client ID tipe "Web application" di https://console.cloud.google.com');
            $this->line('  2. Daftarkan Redirect URI di atas (persis sama) pada "Authorized redirect URIs"');
            $this->line('  3. Isi GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET pada berkas .env');
            $this->line('  4. Jalankan: php artisan config:clear');
            $this->line('  5. Cek lagi: php artisan google:cek');
            $this->newLine();
            $this->line('  Panduan lengkap: docs/SETUP-GOOGLE-LOGIN.md');
        } else {
            $this->info('Kredensial terisi. Pastikan Redirect URI di atas terdaftar PERSIS SAMA di Google Cloud Console.');
            $this->line('Bila muncul "redirect_uri_mismatch", berarti URI di Console berbeda (http/https, localhost vs 127.0.0.1, atau port).');
        }

        $this->newLine();

        return self::SUCCESS;
    }
}