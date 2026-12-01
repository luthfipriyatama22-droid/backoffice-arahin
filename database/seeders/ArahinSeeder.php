<?php

namespace Database\Seeders;

use App\Models\AreaOffline;
use App\Models\AuditLog;
use App\Models\Kategori;
use App\Models\LaporanRute;
use App\Models\OverrideEdge;
use App\Models\PengaturanApp;
use App\Models\PengaturanRute;
use App\Models\Poi;
use App\Models\PoiFoto;
use App\Models\ProfilKecepatan;
use App\Models\Rilis;
use App\Models\RilisItem;
use App\Models\Trayek;
use App\Models\UsulanPoi;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data awal ARAHIN (Purwokerto & Banyumas). */
class ArahinSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedKategori();
        $this->seedPoi();
        $this->seedAreaOffline();
        $this->seedRilis();
        $this->seedKalibrasi();
        $this->seedModerasi();
        $this->seedOperasional();
    }

    /** Empat akun admin, satu untuk setiap peran (RBAC). */
    private function seedUsers(): void
    {
        $data = [
            ['name' => 'Raka Pratama',   'email' => 'raka@arahin.id',   'peran' => 'superadmin'],
            ['name' => 'Nadia Kusuma',   'email' => 'nadia@arahin.id',  'peran' => 'editor'],
            ['name' => 'Dimas Prasetyo', 'email' => 'dimas@arahin.id',  'peran' => 'verifikator'],
            ['name' => 'Bagas Wijaya',   'email' => 'bagas@arahin.id',  'peran' => 'operator'],
        ];

        foreach ($data as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                ['name' => $u['name'], 'peran' => $u['peran'], 'password' => 'password']
            );
        }
    }

    private function seedKategori(): void
    {
        $data = [
            ['nama' => 'Café',                'grup' => 'singgah',   'ikon' => 'coffee',  'warna' => '#B86F52', 'urutan' => 1, 'osm_tag' => 'amenity=cafe'],
            ['nama' => 'Wisata',              'grup' => 'tujuan',    'ikon' => 'compass', 'warna' => '#3F6B4F', 'urutan' => 2, 'osm_tag' => 'tourism=attraction|viewpoint'],
            ['nama' => 'Toko Roti',           'grup' => 'singgah',   'ikon' => 'bag',     'warna' => '#C69A55', 'urutan' => 3, 'osm_tag' => 'shop=bakery|pastry'],
            ['nama' => 'Fasilitas Mobilitas', 'grup' => 'mobilitas', 'ikon' => 'route',   'warna' => '#294936', 'urutan' => 4, 'osm_tag' => 'railway=station|amenity=bus_station|fuel'],
        ];

        foreach ($data as $k) {
            Kategori::updateOrCreate(['nama' => $k['nama']], $k + ['aktif' => true]);
        }
    }

    private function seedPoi(): void
    {
        $kat = Kategori::pluck('id', 'nama');
        $adminId = User::where('peran', 'superadmin')->value('id');
        $sekarang = now();

        $pois = [
            [
                'nama' => 'Lokawisata Baturraden', 'slug' => 'lokawisata-baturraden',
                'kategori' => 'Wisata', 'deskripsi' => 'Kawasan wisata alam dan pemandian air hangat di lereng selatan Gunung Slamet, 18,4 km utara pusat kota Purwokerto.',
                'lat' => -7.3150, 'lon' => 109.2289, 'jam_buka' => '07:00 – 17:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '@lokawisatabaturraden',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/48192011',
                'foto' => ['baturraden_gerbang_utama.jpg', 'Survei Lapangan Arahin · Nov 2026'],
            ],
            [
                'nama' => 'Society Coffee House', 'slug' => 'society-coffee-house',
                'kategori' => 'Café', 'deskripsi' => 'Kedai kopi spesialti dan ruang singgah nyaman di koridor utama Jl. Prof. Dr. Suharso, Purwokerto Timur.',
                'lat' => -7.4219, 'lon' => 109.2439, 'jam_buka' => '08:00 – 23:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['wifi', 'parkir', 'toilet', 'colokan'], 'kontak' => '@societycoffeehouse',
                'rating_awal' => 4.7, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/77319022',
                'foto' => ['society_coffee_fasad.jpg', 'Izin Pemilik · Okt 2026'],
            ],
            [
                'nama' => 'Stasiun Purwokerto', 'slug' => 'stasiun-purwokerto',
                'kategori' => 'Fasilitas Mobilitas', 'deskripsi' => 'Simpul transportasi kereta api utama DAOP 5 Purwokerto dengan akses langsung ke angkutan kota dan koridor pusat.',
                'lat' => -7.4192, 'lon' => 109.2220, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '121 (KAI)',
                'rating_awal' => 4.9, 'status' => 'published', 'sumber' => 'osm', 'osm_id' => 'way/19204412',
                'foto' => ['stasiun_purwokerto_pintu_timur.jpg', 'Tim Mobilitas Arahin'],
            ],
            [
                'nama' => 'Toko Roti Go Purwokerto', 'slug' => 'toko-roti-go',
                'kategori' => 'Toko Roti', 'deskripsi' => 'Toko roti legendaris sejak 1898 di Jl. Jenderal Soedirman, titik singgah ideal dalam rute pusat kota.',
                'lat' => -7.4256, 'lon' => 109.2335, 'jam_buka' => '07:30 – 20:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir'], 'kontak' => '(0281) 636252',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/88310293',
                'foto' => ['toko_roti_go_soedirman.jpg', 'Dokumentasi Lapangan Arahin'],
            ],
            [
                'nama' => 'Menara Pandang Teratai', 'slug' => 'menara-pandang-teratai',
                'kategori' => 'Wisata', 'deskripsi' => 'Menara observasi setinggi 117 meter di koridor Jl. Bung Karno Purwokerto dengan area parkir terpadu.',
                'lat' => -7.4283, 'lon' => 109.2319, 'jam_buka' => '09:00 – 22:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola'], 'kontak' => '@menarapandangteratai',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'way/9812312',
                'foto' => ['menara_teratai_bungkarno.jpg', 'Tim Lapangan Arahin'],
            ],
            [
                'nama' => 'Rita Supermall (Entri OSM #2)', 'slug' => 'rita-supermall-duplikat',
                'kategori' => 'Fasilitas Mobilitas', 'deskripsi' => 'Entri impor OSM berjarak 45 meter dari simpul utama Alun-Alun Purwokerto. Perlu digabungkan (merge).',
                'lat' => -7.4244, 'lon' => 109.2305, 'jam_buka' => '10:00 – 22:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'wifi'], 'kontak' => '-',
                'rating_awal' => 4.6, 'status' => 'draft', 'sumber' => 'osm', 'osm_id' => 'node/55192014',
                'foto' => ['rita_supermall_alun.jpg', 'Survei Lapangan Arahin'],
            ],
            [
                'nama' => 'Quattro Cafe Purwokerto', 'slug' => 'quattro-cafe-purwokerto',
                'kategori' => 'Café', 'deskripsi' => 'Restoran dan kedai kopi di Jl. Pungkuran dekat Alun-Alun Purwokerto dengan akses parkir luas.',
                'lat' => -7.4247, 'lon' => 109.2308, 'jam_buka' => '10:00 – 23:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['wifi', 'parkir', 'toilet', 'mushola', 'colokan'], 'kontak' => '@quattrocafepwt',
                'rating_awal' => 4.7, 'status' => 'draft', 'sumber' => 'manual', 'osm_id' => null,
                'foto' => ['quattro_cafe_pungkuran.jpg', 'Izin Pengelola · Nov 2026'],
            ],
        ];

        foreach ($pois as $p) {
            $poi = Poi::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'nama' => $p['nama'],
                    'kategori_id' => $kat[$p['kategori']],
                    'deskripsi' => $p['deskripsi'],
                    'lat' => $p['lat'],
                    'lon' => $p['lon'],
                    'jam_buka' => $p['jam_buka'],
                    'rentang_harga' => $p['rentang_harga'],
                    'fasilitas' => $p['fasilitas'],
                    'kontak' => $p['kontak'],
                    'rating_awal' => $p['rating_awal'],
                    'tag' => ['purwokerto', 'banyumas'],
                    'status' => $p['status'],
                    'sumber' => $p['sumber'],
                    'osm_id' => $p['osm_id'],
                    'dibuat_oleh' => $adminId,
                    'dibuat_pada' => $sekarang,
                    'diubah_oleh' => $adminId,
                    'diubah_pada' => $sekarang,
                ]
            );

            if ($poi->fotos()->count() === 0) {
                PoiFoto::create([
                    'poi_id' => $poi->id,
                    'berkas' => $p['foto'][0],
                    'lebar' => 1200,
                    'tinggi' => 900,
                    'atribusi' => $p['foto'][1],
                    'utama' => true,
                    'urutan' => 1,
                ]);
            }
        }
    }

    private function seedAreaOffline(): void
    {
        $data = [
            ['nama' => 'Purwokerto Kota (z0–15)', 'bbox' => '109.18,-7.47,109.29,-7.38', 'maxzoom' => 15,
             'ukuran_byte' => 4718592, 'ukuran_label' => '4,5 MB', 'berkas' => 'purwokerto_kota_z0-15.pmtiles',
             'url' => 'https://cdn.arahin.id/tiles/purwokerto_kota_z0-15.pmtiles', 'perlu_update' => false],
            ['nama' => 'Banyumas + Purwokerto (z0–14)', 'bbox' => '108.90,-7.75,109.75,-7.15', 'maxzoom' => 14,
             'ukuran_byte' => 12582912, 'ukuran_label' => '12 MB', 'berkas' => 'banyumas_purwokerto_z0-14.pmtiles',
             'url' => 'https://cdn.arahin.id/tiles/banyumas_purwokerto_z0-14.pmtiles', 'perlu_update' => false],
            ['nama' => 'Banyumas + Purwokerto Detail (z0–15)', 'bbox' => '108.90,-7.75,109.75,-7.15', 'maxzoom' => 15,
             'ukuran_byte' => 42991616, 'ukuran_label' => '41 MB', 'berkas' => 'banyumas_purwokerto_z0-15.pmtiles',
             'url' => 'https://cdn.arahin.id/tiles/banyumas_purwokerto_z0-15.pmtiles', 'perlu_update' => true],
        ];

        foreach ($data as $a) {
            AreaOffline::updateOrCreate(['berkas' => $a['berkas']], $a + ['aktif' => true]);
        }
    }

    private function seedRilis(): void
    {
        $data = [
            ['versi' => 1, 'catatan' => 'Rilis awal kurasi POI Purwokerto.', 'jumlah_poi' => 2, 'jumlah_area' => 1,
             'ukuran_byte' => 5242880, 'hash_mapdata' => 'sha256:1a2b3c4d...aa11', 'status' => 'ditarik',
             'dibuat_oleh' => 'Nadia Kusuma', 'dibuat_pada' => now()->subDays(20), 'diaktifkan_pada' => now()->subDays(20)],
            ['versi' => 2, 'catatan' => 'Penambahan koridor pusat kota dan Stasiun Purwokerto.', 'jumlah_poi' => 3, 'jumlah_area' => 2,
             'ukuran_byte' => 10485760, 'hash_mapdata' => 'sha256:2b3c4d5e...bb22', 'status' => 'ditarik',
             'dibuat_oleh' => 'Bagas Wijaya', 'dibuat_pada' => now()->subDays(14), 'diaktifkan_pada' => now()->subDays(14)],
            ['versi' => 3, 'catatan' => 'Pembaruan data Lokawisata Baturraden, Stasiun Purwokerto, dan Society Coffee House.', 'jumlah_poi' => 3, 'jumlah_area' => 2,
             'ukuran_byte' => 17301504, 'hash_mapdata' => 'sha256:4d19a08b...11e4', 'status' => 'ditarik',
             'dibuat_oleh' => 'Raka Pratama', 'dibuat_pada' => now()->subDays(5), 'diaktifkan_pada' => now()->subDays(5)],
            ['versi' => 4, 'catatan' => 'Penambahan koridor Bung Karno, kurasi 5 toko roti Purwokerto, dan pembaruan profil kecepatan arteri.', 'jumlah_poi' => 5, 'jumlah_area' => 3,
             'ukuran_byte' => 48234496, 'hash_mapdata' => 'sha256:9f84c2e1...7b3a', 'status' => 'aktif',
             'dibuat_oleh' => 'Bagas Wijaya', 'dibuat_pada' => now()->subDays(2), 'diaktifkan_pada' => now()->subDays(2)],
        ];

        foreach ($data as $r) {
            $rilis = Rilis::updateOrCreate(['versi' => $r['versi']], $r);

            if ($rilis->items()->count() === 0 && $r['versi'] >= 3) {
                RilisItem::create(['rilis_id' => $rilis->id, 'aksi' => 'tambah', 'entitas' => 'poi', 'ringkasan' => 'Lokawisata Baturraden (Wisata)']);
                RilisItem::create(['rilis_id' => $rilis->id, 'aksi' => 'tambah', 'entitas' => 'poi', 'ringkasan' => 'Stasiun Purwokerto (Fasilitas Mobilitas)']);
                RilisItem::create(['rilis_id' => $rilis->id, 'aksi' => 'ubah', 'entitas' => 'area_offline', 'ringkasan' => 'banyumas_purwokerto_z0-15.pmtiles (41 MB)']);
            }
        }
    }

    private function seedKalibrasi(): void
    {
        $profil = [
            ['kelas_jalan' => 'primary',     'label' => 'Jalan Arteri Utama (Jl. Jend. Soedirman / Raya Baturraden)', 'km_per_jam' => 42],
            ['kelas_jalan' => 'secondary',   'label' => 'Jalan Kolektor (Jl. Bung Karno / Prof. Dr. Suharso)',        'km_per_jam' => 34],
            ['kelas_jalan' => 'tertiary',    'label' => 'Jalan Penghubung Kecamatan',                                 'km_per_jam' => 28],
            ['kelas_jalan' => 'residential', 'label' => 'Jalan Permukiman & Lingkungan',                              'km_per_jam' => 20],
        ];

        foreach ($profil as $p) {
            ProfilKecepatan::updateOrCreate(['kelas_jalan' => $p['kelas_jalan']], $p + ['aktif' => true]);
        }

        foreach ([
            'batas_detour_menit' => 10,
            'penalti_belok_detik' => 18,
            'pengali_jam_sibuk' => 1.25,
        ] as $kunci => $nilai) {
            PengaturanRute::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        }

        $override = [
            ['segmen' => 'Jl. Situmpur – Gang Kauman Lama', 'lat1' => -7.4241, 'lon1' => 109.2312, 'lat2' => -7.4248, 'lon2' => 109.2320,
             'tipe' => 'larang_moda', 'moda' => 'mobil', 'alasan' => 'Lebar gang 2,1 meter — hanya dapat dilalui motor & pejalan kaki', 'berlaku' => 'Permanen'],
            ['segmen' => 'Jl. Jenderal Soedirman (Alun-Alun Purwokerto)', 'lat1' => -7.4243, 'lon1' => 109.2298, 'lat2' => -7.4245, 'lon2' => 109.2324,
             'tipe' => 'tutup', 'moda' => 'semua', 'alasan' => 'Penutupan sementara Car Free Day setiap Minggu 06:00–09:00 WIB', 'berlaku' => 'Minggu · 06:00–09:00'],
            ['segmen' => 'Jl. Masjid – Pungkuran', 'lat1' => -7.4235, 'lon1' => 109.2301, 'lat2' => -7.4247, 'lon2' => 109.2308,
             'tipe' => 'paksa_arah', 'moda' => 'mobil', 'alasan' => 'Pemberlakuan satu arah ke selatan sesuai rambu Dishub Banyumas', 'berlaku' => 'Permanen'],
        ];

        foreach ($override as $o) {
            OverrideEdge::updateOrCreate(['segmen' => $o['segmen']], $o);
        }
    }

    private function seedModerasi(): void
    {
        $kat = Kategori::pluck('id', 'nama');

        $usulan = [
            ['nama' => 'Kopi Keprok Baturraden', 'kategori' => 'Café', 'lat' => -7.3292, 'lon' => 109.2278,
             'catatan' => 'Kedai kopi tepi jalan raya Baturraden KM 12, parkir mobil tersedia 8 slot.',
             'foto_berkas' => 'usulan_kopi_keprok.jpg', 'pengaju' => 'Pengguna #8821 (Anonim)'],
            ['nama' => 'Halte Trans Banyumas Koridor 1 (Unsoed)', 'kategori' => 'Fasilitas Mobilitas', 'lat' => -7.4085, 'lon' => 109.2481,
             'catatan' => 'Titik naik turun bus Trans Banyumas depan kampus Unsoed Grendeng.',
             'foto_berkas' => 'usulan_halte_unsoed.jpg', 'pengaju' => 'hendra.bms@email.com'],
        ];

        foreach ($usulan as $u) {
            UsulanPoi::updateOrCreate(
                ['nama' => $u['nama']],
                [
                    'kategori_id' => $kat[$u['kategori']],
                    'lat' => $u['lat'], 'lon' => $u['lon'], 'catatan' => $u['catatan'],
                    'foto_berkas' => $u['foto_berkas'], 'pengaju' => $u['pengaju'], 'status' => 'baru',
                ]
            );
        }

        $laporan = [
            ['titik_awal' => '-7.4192, 109.2220 (Stasiun Purwokerto)', 'titik_tujuan' => '-7.4247, 109.2308 (Quattro Cafe)',
             'jenis' => 'melawan_arah', 'catatan' => 'Aplikasi mengarahkan belok kanan ke Jl. Masjid yang diberlakukan satu arah ke selatan.',
             'status' => 'baru', 'dilaporkan_pada' => now()->subHours(4)],
            ['titik_awal' => '-7.4256, 109.2335 (Purwokerto)', 'titik_tujuan' => '-7.3150, 109.2289 (Baturraden)',
             'jenis' => 'jalan_tutup', 'catatan' => 'Perbaikan gorong-gorong di segmen Rempoah menyebabkan pengalihan arus.',
             'status' => 'diproses', 'tindakan' => 'override', 'dilaporkan_pada' => now()->subDay()],
        ];

        foreach ($laporan as $l) {
            LaporanRute::updateOrCreate(['titik_awal' => $l['titik_awal'], 'jenis' => $l['jenis']], $l);
        }
    }

    private function seedOperasional(): void
    {
        Trayek::updateOrCreate(['nama' => 'Trans Banyumas Koridor 1'], [
            'moda' => 'Bus Rapid Transit',
            'rute' => 'Terminal Bulupitu → Stasiun Purwokerto → Unsoed → Terminal Baturraden',
            'tarif' => 'Rp 3.900', 'jadwal' => '05:30 – 20:00 WIB',
        ]);
        Trayek::updateOrCreate(['nama' => 'Trans Banyumas Koridor 2'], [
            'moda' => 'Bus Rapid Transit',
            'rute' => 'Terminal Notog → Patikraja → Alun-Alun Purwokerto → Kebondalem',
            'tarif' => 'Rp 3.900', 'jadwal' => '05:30 – 20:00 WIB',
        ]);

        PengaturanApp::simpan('versi_minimum', '1.2.0');
        PengaturanApp::simpan('ai_planner_aktif', '1');
        PengaturanApp::simpan('pengumuman', 'Dataset Rilis v4 aktif: mendukung rute multi-stop Purwokerto & Baturraden secara penuh saat offline.');

        if (AuditLog::count() === 0) {
            $admin = User::where('peran', 'operator')->first();
            $editor = User::where('peran', 'editor')->first();
            $verif = User::where('peran', 'verifikator')->first();

            AuditLog::insert([
                ['user_id' => $admin->id, 'admin_nama' => $admin->name, 'peran' => 'operator', 'aksi' => 'publish', 'entitas' => 'rilis',
                 'entitas_id' => 4, 'nilai_lama' => '{"status":"draf"}', 'nilai_baru' => '{"status":"aktif","versi":4}',
                 'alamat_ip' => '103.144.12.8', 'waktu' => now()->subDays(2)],
                ['user_id' => $editor->id, 'admin_nama' => $editor->name, 'peran' => 'editor', 'aksi' => 'create', 'entitas' => 'poi',
                 'entitas_id' => 7, 'nilai_lama' => null, 'nilai_baru' => '{"nama":"Quattro Cafe Purwokerto","status":"draft"}',
                 'alamat_ip' => '103.144.12.19', 'waktu' => now()->subDays(2)->addHour()],
                ['user_id' => $verif->id, 'admin_nama' => $verif->name, 'peran' => 'verifikator', 'aksi' => 'update', 'entitas' => 'laporan_rute',
                 'entitas_id' => 2, 'nilai_lama' => '{"status":"baru"}', 'nilai_baru' => '{"status":"diproses","tindakan":"override"}',
                 'alamat_ip' => '103.144.12.24', 'waktu' => now()->subDays(3)],
            ]);
        }
    }
}
