<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom pendukung login Google & verifikasi email saat pendaftaran.
 *
 * - google_id              : ID akun Google (sub) bila admin masuk lewat Google.
 * - kode_verifikasi        : hash kode 6 digit yang dikirim ke surel saat daftar.
 * - kode_kedaluwarsa_pada  : batas waktu kode verifikasi (10 menit).
 * - percobaan_verifikasi   : jumlah percobaan memasukkan kode (maks. 5).
 * - password               : dibuat nullable karena akun Google tidak punya sandi lokal.
 *
 * Kolom-kolom ini bersifat teknis (bukan bagian ERD MK-1) dan dijelaskan
 * pada docs/LAPORAN-TUGAS-MK3.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_user', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('id');
            $table->string('kode_verifikasi')->nullable()->after('pin');
            $table->timestamp('kode_kedaluwarsa_pada')->nullable()->after('kode_verifikasi');
            $table->unsignedTinyInteger('percobaan_verifikasi')->default(0)->after('kode_kedaluwarsa_pada');
        });

        Schema::table('admin_user', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('admin_user', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'kode_verifikasi', 'kode_kedaluwarsa_pada', 'percobaan_verifikasi']);
        });
    }
};