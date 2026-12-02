<?php

namespace App\Console\Commands;

use App\Http\Controllers\GoogleAuthController;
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
        $masalah = GoogleAuthController::masalahKonfigurasi();

        $this->newLine();
        $this->line('  <options=bold>Status Login Google (OAuth 2.0)</>');
        $this->line('  ' . str_repeat('─', 58));
        $this->line('  GOOGLE_CLIENT_ID     : ' . ($clientId !== '' ? $clientId : '<fg=red>KOSONG</>'));
        $this->line('  GOOGLE_CLIENT_SECRET : ' . ($clientSecret !== '' ? 'terisi (' . strlen($clientSecret) . ' karakter)' : '<fg=red>KOSONG</>'));
        $this->line('  Redirect URI         : ' . $redirect);
        $this->line('  Status               : ' . ($masalah === null ? '<fg=green>SIAP</>' : '<fg=yellow>BELUM SIAP</>'));
        $this->newLine();

        if ($masalah !== null) {
            $this->error('Masalah: ' . $masalah);
            $this->newLine();
            $this->warn('Langkah perbaikan:');
            $this->line('  1. Buka https://console.cloud.google.com → APIs & Services → Credentials');
            $this->line('  2. Create Credentials → OAuth client ID → tipe "Web application"');
            $this->line('  3. Authorized redirect URIs, tambahkan DUA baris:');
            $this->line('       http://127.0.0.1:8000/auth/google/callback');
            $this->line('       http://localhost:8000/auth/google/callback');
            $this->line('  4. Salin "Client ID" (berakhiran .apps.googleusercontent.com) dan "Client secret"');
            $this->line('  5. Tempel ke .env → lalu jalankan: php artisan config:clear && php artisan google:cek');
            $this->newLine();
            $this->line('  Panduan lengkap: docs/SETUP-GOOGLE-LOGIN.md');
        } else {
            $this->info('Kredensial valid. Pastikan Redirect URI di atas terdaftar PERSIS SAMA di Google Cloud Console.');
            $this->line('Bila muncul "redirect_uri_mismatch", URI di Console berbeda (http/https, localhost vs 127.0.0.1, atau port).');
            $this->line('Bila muncul "Access blocked", tambahkan email Anda di OAuth consent screen → Test users.');
        }

        $this->newLine();

        return self::SUCCESS;
    }
}