<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AreaOfflineController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\KalibrasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanRuteController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PoiController;
use App\Http\Controllers\PoiFotoController;
use App\Http\Controllers\RilisController;
use App\Http\Controllers\UsulanPoiController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', fn () => redirect('/dashboard'));

// Autentikasi
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Verifikasi email setelah pendaftaran (kode 6 digit)
Route::get('/register/verifikasi', [AuthController::class, 'showVerifikasi'])->name('verifikasi.email');
Route::post('/register/verifikasi', [AuthController::class, 'verifikasiKode'])->name('verifikasi.email.proses');
Route::post('/register/verifikasi/kirim-ulang', [AuthController::class, 'kirimUlangKode'])->name('verifikasi.email.kirimulang');

// Login dengan akun Google (OAuth 2.0)
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/pin', [AuthController::class, 'verifyPin'])->name('login.pin');
Route::post('/login/pin/batal', [AuthController::class, 'cancelPin'])->name('login.pin.cancel');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dasbor & CRUD (hanya untuk admin yang sudah masuk)
Route::middleware('auth')->group(function () {

    // Ringkasan & peta sebaran
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/peta', [DashboardController::class, 'peta'])->name('peta');

    // POI (P0)
    Route::get('/poi', [PoiController::class, 'index'])->name('poi.index');
    Route::post('/poi', [PoiController::class, 'store'])->name('poi.store');
    Route::put('/poi/{poi}', [PoiController::class, 'update'])->name('poi.update');
    Route::delete('/poi/{poi}', [PoiController::class, 'destroy'])->name('poi.destroy');
    Route::post('/poi/{poi}/pulihkan', [PoiController::class, 'pulihkan'])->name('poi.pulihkan');
    Route::delete('/poi/{poi}/permanen', [PoiController::class, 'hapusPermanen'])->name('poi.permanen');
    Route::post('/poi/{poi}/publikasi', [PoiController::class, 'publish'])->name('poi.publish');
    Route::post('/poi/{poi}/gabung', [PoiController::class, 'merge'])->name('poi.merge');

    // Foto POI (P0)
    Route::post('/poi/{poi}/foto', [PoiFotoController::class, 'store'])->name('foto.store');
    Route::post('/foto/{foto}/utama', [PoiFotoController::class, 'utama'])->name('foto.utama');
    Route::delete('/foto/{foto}', [PoiFotoController::class, 'destroy'])->name('foto.destroy');

    // Kategori (P0)
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::post('/kategori/{kategori}/toggle', [KategoriController::class, 'toggle'])->name('kategori.toggle');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::post('/kategori/{kategori}/hapus-pindahkan', [KategoriController::class, 'destroyPindah'])->name('kategori.destroyPindah');

    // Rilis dataset (P0)
    Route::get('/rilis', [RilisController::class, 'index'])->name('rilis.index');
    Route::post('/rilis', [RilisController::class, 'store'])->name('rilis.store');
    Route::post('/rilis/{rilis}/rollback', [RilisController::class, 'rollback'])->name('rilis.rollback');
    Route::get('/rilis/{rilis}/unduh', [RilisController::class, 'unduh'])->name('rilis.unduh');

    // Area offline (P1)
    Route::get('/area-offline', [AreaOfflineController::class, 'index'])->name('offline.index');
    Route::post('/area-offline', [AreaOfflineController::class, 'store'])->name('offline.store');
    Route::post('/area-offline/{area}/potong', [AreaOfflineController::class, 'potong'])->name('offline.potong');

    // Kalibrasi & override graf (P1)
    Route::get('/kalibrasi', [KalibrasiController::class, 'index'])->name('kalibrasi.index');
    Route::post('/kalibrasi/kecepatan/{kelas}', [KalibrasiController::class, 'updateKecepatan'])->name('kalibrasi.kecepatan');
    Route::post('/kalibrasi/rute', [KalibrasiController::class, 'updateRute'])->name('kalibrasi.rute');
    Route::post('/kalibrasi/uji-rute', [KalibrasiController::class, 'ujiRute'])->name('kalibrasi.uji');
    Route::post('/kalibrasi/override', [KalibrasiController::class, 'storeOverride'])->name('kalibrasi.override.store');
    Route::delete('/kalibrasi/override/{override}', [KalibrasiController::class, 'destroyOverride'])->name('kalibrasi.override.destroy');

    // Moderasi usulan POI (P1)
    Route::get('/moderasi', [UsulanPoiController::class, 'index'])->name('moderasi.index');
    Route::post('/usulan/{usulan}/setujui', [UsulanPoiController::class, 'setujui'])->name('usulan.setujui');
    Route::post('/usulan/{usulan}/tolak', [UsulanPoiController::class, 'tolak'])->name('usulan.tolak');

    // Laporan rute salah (P1)
    Route::get('/laporan', [LaporanRuteController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/{laporan}/tindak', [LaporanRuteController::class, 'tindak'])->name('laporan.tindak');

    // Akun admin (P1)
    Route::get('/akun-admin', [AdminUserController::class, 'index'])->name('admin.index');
    Route::post('/akun-admin', [AdminUserController::class, 'store'])->name('admin.store');
    Route::post('/akun-admin/{user}/toggle', [AdminUserController::class, 'toggle'])->name('admin.toggle');
    Route::post('/akun-admin/{user}/reset', [AdminUserController::class, 'reset'])->name('admin.reset');
    Route::post('/akun-admin/{user}/pin', [AdminUserController::class, 'updatePin'])->name('admin.pin');
    Route::post('/akun-admin/{user}/peran', [AdminUserController::class, 'updatePeran'])->name('admin.peran');
    Route::put('/akun-admin/{user}', [AdminUserController::class, 'update'])->name('admin.update');
    Route::delete('/akun-admin/{user}', [AdminUserController::class, 'destroy'])->name('admin.destroy');

    // Audit log (P1)
    Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/audit/ekspor', [AuditLogController::class, 'ekspor'])->name('audit.ekspor');

    // Trayek & pengaturan (P2)
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan/trayek', [PengaturanController::class, 'storeTrayek'])->name('trayek.store');
    Route::post('/pengaturan/app', [PengaturanController::class, 'updateApp'])->name('pengaturan.app');
    Route::post('/pengaturan/ai', [PengaturanController::class, 'toggleAi'])->name('pengaturan.ai');
});