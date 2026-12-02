<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoFactorPinTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(string $peran = 'superadmin', string $pin = '123456'): User
    {
        return User::create([
            'name'     => 'Admin ' . ucfirst($peran),
            'surel'    => $peran . '@arahin.id',
            'password' => 'password',
            'pin'      => $pin,
            'peran'    => $peran,
            'aktif'    => true,
        ]);
    }

    public function test_login_membutuhkan_verifikasi_pin_sebelum_masuk_dasbor(): void
    {
        $admin = $this->buatAdmin('superadmin', '654321');

        // Tahap 1: surel & sandi valid -> belum login, masuk sesi pending 2FA
        $res1 = $this->post('/login', [
            'surel'    => $admin->surel,
            'password' => 'password',
        ]);

        $res1->assertRedirect(route('login'));
        $res1->assertSessionHas('2fa_pending.user_id', $admin->id);
        $this->assertGuest();

        // Halaman login kini menampilkan jendela PIN 6 digit
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masukkan PIN 6 Digit')
            ->assertSee($admin->surel);

        // Tahap 2: PIN salah ditolak
        $resSalah = $this->post('/login/pin', ['pin' => '000000']);
        $resSalah->assertRedirect(route('login'));
        $resSalah->assertSessionHasErrors('pin', null, 'pin');
        $this->assertGuest();

        // Tahap 2: PIN benar berhasil masuk dasbor
        $resBenar = $this->post('/login/pin', ['pin' => '654321']);
        $resBenar->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('audit_log', [
            'admin_id' => $admin->id,
            'aksi'     => 'login',
            'entitas'  => 'admin_user',
        ]);
    }

    public function test_sesi_pin_dibatalkan_setelah_lima_kali_salah(): void
    {
        $admin = $this->buatAdmin('superadmin', '112233');

        $this->post('/login', [
            'surel'    => $admin->surel,
            'password' => 'password',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->post('/login/pin', ['pin' => '999999']);
            $res->assertRedirect(route('login'));
        }

        $this->assertGuest();
        $this->assertFalse(session()->has('2fa_pending'));
    }

    public function test_batal_verifikasi_pin_menghapus_sesi_pending(): void
    {
        $admin = $this->buatAdmin('superadmin', '123456');

        $this->post('/login', [
            'surel'    => $admin->surel,
            'password' => 'password',
        ])->assertSessionHas('2fa_pending');

        $this->post('/login/pin/batal')
            ->assertRedirect(route('login'))
            ->assertSessionMissing('2fa_pending');
    }

    public function test_superadmin_dapat_tambah_admin_dengan_pin_dan_ubah_pin(): void
    {
        $super = $this->buatAdmin('superadmin', '123456');

        // Validasi menolak PIN tidak 6 digit
        $this->actingAs($super)
            ->post('/akun-admin', [
                'name'     => 'Admin Baru',
                'surel'    => 'baru@arahin.id',
                'peran'    => 'editor',
                'password' => 'rahasia123',
                'pin'      => '123',
            ])
            ->assertSessionHasErrors('pin');

        // Tambah admin baru dengan PIN 6 digit valid
        $this->actingAs($super)
            ->post('/akun-admin', [
                'name'     => 'Admin Baru',
                'surel'    => 'baru@arahin.id',
                'peran'    => 'editor',
                'password' => 'rahasia123',
                'pin'      => '246810',
            ])
            ->assertSessionHas('success');

        $baru = User::where('surel', 'baru@arahin.id')->firstOrFail();
        $this->assertNotEquals('246810', $baru->pin); // Tersimpan ter-hash
        $this->assertTrue(Hash::check('246810', $baru->pin));

        // Ubah PIN akun baru
        $this->actingAs($super)
            ->post(route('admin.pin', $baru), ['pin' => '987654'])
            ->assertSessionHas('success');

        $baru->refresh();
        $this->assertFalse(Hash::check('246810', $baru->pin));
        $this->assertTrue(Hash::check('987654', $baru->pin));
    }

    public function test_editor_tidak_boleh_mengubah_pin_admin(): void
    {
        $super = $this->buatAdmin('superadmin', '123456');
        $editor = $this->buatAdmin('editor', '654321');

        $this->actingAs($editor)
            ->post(route('admin.pin', $super), ['pin' => '999999'])
            ->assertForbidden();
    }
}
