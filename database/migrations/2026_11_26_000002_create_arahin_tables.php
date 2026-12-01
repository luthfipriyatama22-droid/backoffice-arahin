<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Skema tabel ARAHIN (CRUD ARAHIN §5).
 * Menggantikan tabel cafes & wisatas lama dengan POI terpadu + pendukungnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ===== KATEGORI =====
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('grup');                 // tujuan | singgah | mobilitas
            $table->string('ikon')->nullable();
            $table->string('warna')->nullable();
            $table->integer('urutan')->default(0);
            $table->string('osm_tag')->nullable();
            $table->boolean('aktif')->default(true);
        });

        // ===== POI =====
        Schema::create('poi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->nullable()->unique();
            $table->foreignId('kategori_id')->constrained('kategori');
            $table->text('deskripsi')->nullable();
            $table->double('lat');
            $table->double('lon');
            $table->text('jam_buka')->nullable();
            $table->string('rentang_harga')->nullable();   // murah | sedang | mahal
            $table->text('fasilitas')->nullable();         // JSON array
            $table->string('kontak')->nullable();
            $table->double('rating_awal')->nullable();
            $table->text('tag')->nullable();               // JSON array
            $table->string('status')->default('draft');    // draft|published|rejected|merged
            $table->string('sumber')->default('manual');   // manual|osm|usulan_pengguna
            $table->string('osm_id')->nullable();
            $table->unsignedBigInteger('merged_ke')->nullable();
            $table->unsignedBigInteger('dibuat_oleh')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->unsignedBigInteger('diubah_oleh')->nullable();
            $table->timestamp('diubah_pada')->nullable();
            $table->timestamp('dihapus_pada')->nullable(); // soft delete
        });

        // ===== FOTO POI =====
        Schema::create('poi_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poi_id')->constrained('poi')->cascadeOnDelete();
            $table->string('berkas');
            $table->integer('lebar')->nullable();
            $table->integer('tinggi')->nullable();
            $table->string('atribusi')->nullable();
            $table->boolean('utama')->default(false);
            $table->integer('urutan')->default(0);
        });

        // ===== AREA OFFLINE =====
        Schema::create('area_offline', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('bbox');                  // "west,south,east,north"
            $table->integer('maxzoom')->default(15);
            $table->unsignedBigInteger('ukuran_byte')->nullable();
            $table->string('ukuran_label')->nullable();
            $table->string('berkas');
            $table->string('url')->nullable();
            $table->boolean('perlu_update')->default(false);
            $table->boolean('aktif')->default(true);
        });

        // ===== RILIS DATASET =====
        Schema::create('rilis', function (Blueprint $table) {
            $table->id();
            $table->integer('versi')->unique();
            $table->text('catatan');
            $table->integer('jumlah_poi')->nullable();
            $table->integer('jumlah_area')->nullable();
            $table->unsignedBigInteger('ukuran_byte')->nullable();
            $table->string('hash_mapdata')->nullable();
            $table->string('status')->default('draf');   // draf|aktif|ditarik
            $table->string('dibuat_oleh')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diaktifkan_pada')->nullable();
        });

        Schema::create('rilis_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rilis_id')->constrained('rilis')->cascadeOnDelete();
            $table->string('aksi');                  // tambah|ubah|hapus|publish
            $table->string('entitas');               // poi|kategori|area_offline
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->string('ringkasan')->nullable();
        });

        // ===== KALIBRASI RUTE =====
        Schema::create('profil_kecepatan', function (Blueprint $table) {
            $table->id();
            $table->string('kelas_jalan')->unique();
            $table->string('label')->nullable();
            $table->double('km_per_jam')->default(30);
            $table->boolean('aktif')->default(true);
        });

        Schema::create('pengaturan_rute', function (Blueprint $table) {
            $table->string('kunci')->primary();
            $table->string('nilai');
        });

        Schema::create('override_edge', function (Blueprint $table) {
            $table->id();
            $table->string('segmen');
            $table->double('lat1');
            $table->double('lon1');
            $table->double('lat2');
            $table->double('lon2');
            $table->string('tipe');                  // tutup|larang_moda|paksa_arah
            $table->string('moda')->nullable();
            $table->text('alasan')->nullable();
            $table->string('berlaku')->nullable();
        });

        // ===== MODERASI =====
        Schema::create('usulan_poi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->double('lat')->nullable();
            $table->double('lon')->nullable();
            $table->text('catatan')->nullable();
            $table->string('foto_berkas')->nullable();
            $table->string('pengaju')->nullable();
            $table->string('status')->default('baru');   // baru|disetujui|ditolak
            $table->unsignedBigInteger('diputuskan_oleh')->nullable();
            $table->timestamp('diputuskan_pada')->nullable();
            $table->unsignedBigInteger('poi_id_hasil')->nullable();
        });

        Schema::create('laporan_rute', function (Blueprint $table) {
            $table->id();
            $table->string('titik_awal');
            $table->string('titik_tujuan');
            $table->string('jenis');   // salah_belok|jalan_tutup|terlalu_jauh|melawan_arah|titik_tidak_ada
            $table->text('catatan')->nullable();
            $table->string('status')->default('baru');   // baru|diproses|selesai|diabaikan
            $table->string('tindakan')->nullable();      // override|perbaikan_poi|kirim_ke_osm
            $table->timestamp('dilaporkan_pada')->nullable();
            $table->timestamp('ditutup_pada')->nullable();
        });

        // ===== OPERASIONAL =====
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('admin_nama')->nullable();
            $table->string('peran')->nullable();
            $table->string('aksi');
            $table->string('entitas');
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->string('alamat_ip')->nullable();
            $table->timestamp('waktu')->nullable();
        });

        Schema::create('trayek', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('moda')->nullable();
            $table->text('rute')->nullable();
            $table->string('tarif')->nullable();
            $table->string('jadwal')->nullable();
        });

        Schema::create('pengaturan_app', function (Blueprint $table) {
            $table->string('kunci')->primary();
            $table->string('nilai');
        });
    }

    public function down(): void
    {
        foreach ([
            'pengaturan_app', 'trayek', 'audit_log', 'laporan_rute', 'usulan_poi',
            'override_edge', 'pengaturan_rute', 'profil_kecepatan',
            'rilis_item', 'rilis', 'area_offline', 'poi_foto', 'poi', 'kategori',
        ] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
