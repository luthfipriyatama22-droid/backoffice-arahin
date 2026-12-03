<?php

namespace Tests\Feature;

use App\Http\Controllers\GoogleAuthController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use ReflectionMethod;
use Tests\TestCase;

/**
 * Login Google harus bisa menyelesaikan akun yang masih menunggu verifikasi email:
 * identitas sudah diverifikasi Google, jadi kode email tidak lagi diperlukan.
 */
class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    /** Panggil logika pencocokan profil Google (private) pada controller. */
    private function masukGoogle(array $profil): \Illuminate\Http\RedirectResponse
    {
        $controller = new GoogleAuthController();
        $metode = new ReflectionMethod($controller, 'masukSebagaiAdmin');
        $metode->setAccessible(true);

        $request = Request::create('/auth/google/callback', 'GET');
        $request->setLaravelSession(app('session.store'));

        return $metode->invoke($controller, $request, $profil);
    }

    public function test_akun_yang_menunggu_verifikasi_email_diaktifkan_lewat_login_google(): void
    {
        $user = User::create([
            'name'                 => 'Pendaftar Baru',
            'surel'                => 'pendaftar@gmail.com',
            'password'             => 'rahasia123',
            'peran'                => 'editor',
            'aktif'                => false,
            'kode_verifikasi'      => Hash::make('123456'),
            'kode_kedaluwarsa_pada' => now()->addMinutes(10),
            'percobaan_verifikasi' => 2,
        ]);

        $respon = $this->masukGoogle([
            'sub'   => 'google-uid-1',
            'email' => 'pendaftar@gmail.com',
            'name'  => 'Pendaftar Baru',
        ]);

        $user->refresh();

        $this->assertTrue((bool) $user->aktif, 'Akun seharusnya diaktifkan setelah masuk lewat Google.');
        $this->assertNull($user->kode_verifikasi, 'Kode verifikasi email seharusnya dibersihkan.');
        $this->assertSame(0, (int) $user->percobaan_verifikasi);
        $this->assertSame('google-uid-1', $user->google_id);
        $this->assertStringEndsWith('/dashboard', $respon->getTargetUrl());
    }

    public function test_akun_yang_dinonaktifkan_superadmin_tetap_ditolak(): void
    {
        User::create([
            'name'     => 'Akun Nonaktif',
            'surel'    => 'nonaktif@gmail.com',
            'password' => 'rahasia123',
            'peran'    => 'editor',
            'aktif'    => false,
            // tanpa kode verifikasi => memang dimatikan superadmin, bukan menunggu verifikasi
        ]);

        $respon = $this->masukGoogle([
            'sub'   => 'google-uid-2',
            'email' => 'nonaktif@gmail.com',
            'name'  => 'Akun Nonaktif',
        ]);

        $this->assertStringContainsString('/login', $respon->getTargetUrl());
        $this->assertGuest();
        $this->assertFalse((bool) User::where('surel', 'nonaktif@gmail.com')->first()->aktif);
    }

    public function test_surel_baru_langsung_dibuatkan_akun_editor_yang_aktif(): void
    {
        $this->masukGoogle([
            'sub'   => 'google-uid-3',
            'email' => 'orang.baru@gmail.com',
            'name'  => 'Orang Baru',
        ]);

        $user = User::where('surel', 'orang.baru@gmail.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue((bool) $user->aktif);
        $this->assertSame('editor', $user->peran);
        $this->assertSame('google-uid-3', $user->google_id);
    }
}
