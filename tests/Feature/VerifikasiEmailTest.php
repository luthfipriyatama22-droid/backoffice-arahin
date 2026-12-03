<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Akun yang sudah aktif tetapi masih menyimpan kode verifikasi (mis. kode
 * tertinggal karena admin mengaktifkan manual) tidak boleh terkunci dari login.
 */
class VerifikasiEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_aktif_dengan_kode_tertinggal_tetap_bisa_login(): void
    {
        $user = User::create([
            'name'                  => 'Kode Tertinggal',
            'surel'                 => 'tertinggal@arahin.id',
            'password'              => 'rahasia123',
            'peran'                 => 'editor',
            'aktif'                 => true,
            'kode_verifikasi'       => Hash::make('123456'),
            'kode_kedaluwarsa_pada' => now()->addMinutes(10),
            'percobaan_verifikasi'  => 3,
        ]);

        $respon = $this->post('/login', [
            'surel'    => 'tertinggal@arahin.id',
            'password' => 'rahasia123',
        ]);

        $respon->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNull($user->kode_verifikasi, 'Kode verifikasi tertinggal harus dibersihkan.');
        $this->assertFalse($user->butuhVerifikasiEmail());
    }

    public function test_akun_belum_aktif_diarahkan_ke_halaman_verifikasi(): void
    {
        User::create([
            'name'                 => 'Belum Aktif',
            'surel'                => 'belum.aktif@arahin.id',
            'password'             => 'rahasia123',
            'peran'                => 'editor',
            'aktif'                => false,
            'kode_verifikasi'      => Hash::make('123456'),
            'kode_kedaluwarsa_pada' => now()->addMinutes(10),
        ]);

        $respon = $this->post('/login', [
            'surel'    => 'belum.aktif@arahin.id',
            'password' => 'rahasia123',
        ]);

        $respon->assertRedirect(route('verifikasi.email'));
        $this->assertGuest();
    }

    public function test_akun_dinonaktifkan_tidak_bisa_login(): void
    {
        User::create([
            'name'     => 'Dimatikan',
            'surel'    => 'dimatikan@arahin.id',
            'password' => 'rahasia123',
            'peran'    => 'editor',
            'aktif'    => false,
        ]);

        $respon = $this->post('/login', [
            'surel'    => 'dimatikan@arahin.id',
            'password' => 'rahasia123',
        ]);

        $this->assertGuest();
        $respon->assertSessionHasErrors('surel');
    }
}
