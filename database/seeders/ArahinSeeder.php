<?php

namespace Database\Seeders;

use App\Models\AreaOffline;
use App\Models\AuditLog;
use App\Models\Kategori;
use App\Models\LaporanRute;
use App\Models\OverrideEdge;
use App\Models\Pengaturan;
use App\Models\Poi;
use App\Models\PoiFoto;
use App\Models\Rilis;
use App\Models\Trayek;
use App\Models\UsulanPoi;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh ARAHIN (Purwokerto & Banyumas).
 *
 * Syarat tugas MK-3: minimal 10 baris data realistis pada SETIAP tabel fokus.
 * Fokus CRUD proyek ini = POI dan KATEGORI -> 14 POI dan 12 kategori.
 */
class ArahinSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedKategori();
        $this->seedPoi();
        $this->seedAreaOffline();
        $this->seedRilis();
        $this->seedPengaturan();
        $this->seedModerasi();
        $this->seedOperasional();
    }

    /** Akun admin (ERD: ADMIN_USER). Satu akun demo per peran untuk RBAC. */
    private function seedAdmin(): void
    {
        $data = [
            ['name' => 'Raka Pratama',   'surel' => 'raka@arahin.id',  'peran' => 'superadmin'],
            ['name' => 'Nadia Kusuma',   'surel' => 'nadia@arahin.id', 'peran' => 'editor'],
            ['name' => 'Dimas Prasetyo', 'surel' => 'dimas@arahin.id', 'peran' => 'verifikator'],
            ['name' => 'Bagas Wijaya',   'surel' => 'bagas@arahin.id', 'peran' => 'operator'],
        ];

        foreach ($data as $u) {
            User::updateOrCreate(
                ['surel' => $u['surel']],
                [
                    'name' => $u['name'],
                    'peran' => $u['peran'],
                    'password' => 'password',
                    'pin' => '123456',
                    'aktif' => true,
                ]
            );
        }
    }

    /** 12 kategori (ERD: KATEGORI). */
    private function seedKategori(): void
    {
        $data = [
            ['nama' => 'Café',                 'grup' => 'singgah',   'ikon' => 'coffee',   'warna' => '#B86F52', 'urutan' => 1,  'osm_tag' => 'amenity=cafe'],
            ['nama' => 'Wisata',               'grup' => 'tujuan',    'ikon' => 'compass',  'warna' => '#3F6B4F', 'urutan' => 2,  'osm_tag' => 'tourism=attraction|viewpoint'],
            ['nama' => 'Toko Roti',            'grup' => 'singgah',   'ikon' => 'bag',      'warna' => '#C69A55', 'urutan' => 3,  'osm_tag' => 'shop=bakery|pastry'],
            ['nama' => 'Fasilitas Mobilitas',  'grup' => 'mobilitas', 'ikon' => 'route',    'warna' => '#294936', 'urutan' => 4,  'osm_tag' => 'railway=station|amenity=bus_station'],
            ['nama' => 'Rumah Makan',          'grup' => 'tujuan',    'ikon' => 'utensils', 'warna' => '#8C682B', 'urutan' => 5,  'osm_tag' => 'amenity=restaurant'],
            ['nama' => 'Warung Tradisional',   'grup' => 'tujuan',    'ikon' => 'bowl',     'warna' => '#5C6B73', 'urutan' => 6,  'osm_tag' => 'amenity=fast_food'],
            ['nama' => 'Penginapan',           'grup' => 'tujuan',    'ikon' => 'bed',      'warna' => '#4A6FA5', 'urutan' => 7,  'osm_tag' => 'tourism=hotel|guest_house'],
            ['nama' => 'Tempat Ibadah',        'grup' => 'tujuan',    'ikon' => 'mosque',   'warna' => '#6B8E7F', 'urutan' => 8,  'osm_tag' => 'amenity=place_of_worship'],
            ['nama' => 'Rumah Sakit & Klinik', 'grup' => 'tujuan',    'ikon' => 'cross',    'warna' => '#A05A8B', 'urutan' => 9,  'osm_tag' => 'amenity=hospital|clinic'],
            ['nama' => 'Pasar & Belanja',      'grup' => 'singgah',   'ikon' => 'cart',     'warna' => '#B86F52', 'urutan' => 10, 'osm_tag' => 'amenity=marketplace|shop=supermarket'],
            ['nama' => 'Taman Kota',           'grup' => 'tujuan',    'ikon' => 'tree',     'warna' => '#3F6B4F', 'urutan' => 11, 'osm_tag' => 'leisure=park'],
            ['nama' => 'SPBU & Parkir',        'grup' => 'mobilitas', 'ikon' => 'fuel',     'warna' => '#202420', 'urutan' => 12, 'osm_tag' => 'amenity=fuel|amenity=parking'],
        ];

        foreach ($data as $k) {
            Kategori::updateOrCreate(['nama' => $k['nama']], $k + ['aktif' => true]);
        }
    }

    /** 14 POI (ERD: POI) + 1 foto utama per POI (ERD: POI_FOTO). */
    private function seedPoi(): void
    {
        $kat = Kategori::pluck('id', 'nama');
        $adminId = User::where('peran', 'superadmin')->value('id');
        $sekarang = now();

        $pois = [
            [
                'nama' => 'Lokawisata Baturraden', 'slug' => 'lokawisata-baturraden', 'kategori' => 'Wisata',
                'deskripsi' => 'Kawasan wisata alam dan pemandian air hangat di lereng selatan Gunung Slamet, 18,4 km utara pusat kota Purwokerto.',
                'lat' => -7.3150, 'lon' => 109.2289, 'jam_buka' => '07:00 – 17:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '@lokawisatabaturraden',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/48192011',
                'foto' => ['baturraden_gerbang_utama.jpg', 'Survei Lapangan Arahin · Nov 2026'],
            ],
            [
                'nama' => 'Society Coffee House', 'slug' => 'society-coffee-house', 'kategori' => 'Café',
                'deskripsi' => 'Kedai kopi spesialti dan ruang singgah nyaman di koridor utama Jl. Prof. Dr. Suharso, Purwokerto Timur.',
                'lat' => -7.4219, 'lon' => 109.2439, 'jam_buka' => '08:00 – 23:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['wifi', 'parkir', 'toilet', 'colokan'], 'kontak' => '@societycoffeehouse',
                'rating_awal' => 4.7, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/77319022',
                'foto' => ['society_coffee_fasad.jpg', 'Izin Pemilik · Okt 2026'],
            ],
            [
                'nama' => 'Stasiun Purwokerto', 'slug' => 'stasiun-purwokerto', 'kategori' => 'Fasilitas Mobilitas',
                'deskripsi' => 'Simpul transportasi kereta api utama DAOP 5 Purwokerto dengan akses langsung ke angkutan kota dan koridor pusat.',
                'lat' => -7.4192, 'lon' => 109.2220, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '121 (KAI)',
                'rating_awal' => 4.9, 'status' => 'published', 'sumber' => 'osm', 'osm_id' => 'way/19204412',
                'foto' => ['stasiun_purwokerto_pintu_timur.jpg', 'Tim Mobilitas Arahin'],
            ],
            [
                'nama' => 'Toko Roti Go Purwokerto', 'slug' => 'toko-roti-go', 'kategori' => 'Toko Roti',
                'deskripsi' => 'Toko roti legendaris sejak 1898 di Jl. Jenderal Soedirman, titik singgah ideal dalam rute pusat kota.',
                'lat' => -7.4256, 'lon' => 109.2335, 'jam_buka' => '07:30 – 20:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir'], 'kontak' => '(0281) 636252',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'node/88310293',
                'foto' => ['toko_roti_go_soedirman.jpg', 'Dokumentasi Lapangan Arahin'],
            ],
            [
                'nama' => 'Menara Pandang Teratai', 'slug' => 'menara-pandang-teratai', 'kategori' => 'Taman Kota',
                'deskripsi' => 'Menara observasi setinggi 117 meter di koridor Jl. Bung Karno Purwokerto dengan area parkir terpadu.',
                'lat' => -7.4283, 'lon' => 109.2319, 'jam_buka' => '09:00 – 22:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola'], 'kontak' => '@menarapandangteratai',
                'rating_awal' => 4.8, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'way/9812312',
                'foto' => ['menara_teratai_bungkarno.jpg', 'Tim Lapangan Arahin'],
            ],
            [
                'nama' => 'Rita Supermall (Entri OSM #2)', 'slug' => 'rita-supermall-duplikat', 'kategori' => 'Pasar & Belanja',
                'deskripsi' => 'Entri impor OSM berjarak 45 meter dari simpul utama Alun-Alun Purwokerto. Perlu digabungkan (merge).',
                'lat' => -7.4244, 'lon' => 109.2305, 'jam_buka' => '10:00 – 22:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'wifi'], 'kontak' => '-',
                'rating_awal' => 4.6, 'status' => 'draft', 'sumber' => 'osm', 'osm_id' => 'node/55192014',
                'foto' => ['rita_supermall_alun.jpg', 'Survei Lapangan Arahin'],
            ],
            [
                'nama' => 'Quattro Cafe Purwokerto', 'slug' => 'quattro-cafe-purwokerto', 'kategori' => 'Café',
                'deskripsi' => 'Restoran dan kedai kopi di Jl. Pungkuran dekat Alun-Alun Purwokerto dengan akses parkir luas.',
                'lat' => -7.4247, 'lon' => 109.2308, 'jam_buka' => '10:00 – 23:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['wifi', 'parkir', 'toilet', 'mushola', 'colokan'], 'kontak' => '@quattrocafepwt',
                'rating_awal' => 4.7, 'status' => 'draft', 'sumber' => 'manual', 'osm_id' => null,
                'foto' => ['quattro_cafe_pungkuran.jpg', 'Izin Pengelola · Nov 2026'],
            ],
            [
                'nama' => 'Soto Sokaraja H. Sukirman', 'slug' => 'soto-sokaraja-h-sukirman', 'kategori' => 'Rumah Makan',
                'deskripsi' => 'Rumah makan soto khas Sokaraja dengan kuah kacang, buka pagi hingga sore di jalur utama Sokaraja.',
                'lat' => -7.4550, 'lon' => 109.2890, 'jam_buka' => '06:00 – 17:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola'], 'kontak' => '(0281) 644118',
                'rating_awal' => 4.7, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => null,
                'foto' => ['soto_sokaraja_sukirman.jpg', 'Dokumentasi Lapangan Arahin'],
            ],
            [
                'nama' => 'Warung Mendoan Pak Kumis', 'slug' => 'warung-mendoan-pak-kumis', 'kategori' => 'Warung Tradisional',
                'deskripsi' => 'Warung mendoan tempe khas Banyumas yang digoreng setengah matang, disajikan hangat dengan sambal kecap.',
                'lat' => -7.4302, 'lon' => 109.2401, 'jam_buka' => '15:00 – 22:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'kuliner'], 'kontak' => '0812-2567-8890',
                'rating_awal' => 4.6, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => null,
                'foto' => ['mendoan_pak_kumis.jpg', 'Tim Kuliner Arahin'],
            ],
            [
                'nama' => 'Hotel Surya Yudha', 'slug' => 'hotel-surya-yudha', 'kategori' => 'Penginapan',
                'deskripsi' => 'Hotel bintang tiga di Jl. Jenderal Soedirman dengan ruang pertemuan, kolam renang, dan parkir bus.',
                'lat' => -7.4160, 'lon' => 109.2340, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['wifi', 'parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '(0281) 642020',
                'rating_awal' => 4.5, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'way/77120033',
                'foto' => ['hotel_surya_yudha_fasad.jpg', 'Izin Pengelola · Okt 2026'],
            ],
            [
                'nama' => 'Masjid Agung Baitussalam', 'slug' => 'masjid-agung-baitussalam', 'kategori' => 'Tempat Ibadah',
                'deskripsi' => 'Masjid agung Kabupaten Banyumas di sisi barat Alun-Alun Purwokerto, acuan titik temu warga kota.',
                'lat' => -7.4245, 'lon' => 109.2325, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet'], 'kontak' => '-',
                'rating_awal' => 4.9, 'status' => 'published', 'sumber' => 'osm', 'osm_id' => 'way/44120098',
                'foto' => ['masjid_agung_baitussalam.jpg', '© OpenStreetMap contributors'],
            ],
            [
                'nama' => 'RSUD Prof. Dr. Margono Soekarjo', 'slug' => 'rsud-margono-soekarjo', 'kategori' => 'Rumah Sakit & Klinik',
                'deskripsi' => 'Rumah sakit rujukan utama Banyumas di Jl. Gumbreg, layanan gawat darurat 24 jam.',
                'lat' => -7.4290, 'lon' => 109.2270, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'sedang',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '(0281) 632138',
                'rating_awal' => 4.4, 'status' => 'published', 'sumber' => 'manual', 'osm_id' => 'way/11290123',
                'foto' => ['rsud_margono_igd.jpg', 'Dokumentasi Lapangan Arahin'],
            ],
            [
                'nama' => 'Pasar Wage Purwokerto', 'slug' => 'pasar-wage-purwokerto', 'kategori' => 'Pasar & Belanja',
                'deskripsi' => 'Pasar tradisional terbesar Purwokerto, ramai pada pagi hari dan menjadi simpul kuliner pasar.',
                'lat' => -7.4253, 'lon' => 109.2350, 'jam_buka' => '05:00 – 17:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola', 'kuliner'], 'kontak' => '-',
                'rating_awal' => 4.3, 'status' => 'published', 'sumber' => 'osm', 'osm_id' => 'way/66120077',
                'foto' => ['pasar_wage_blok_a.jpg', '© OpenStreetMap contributors'],
            ],
            [
                'nama' => 'SPBU Jenderal Soedirman', 'slug' => 'spbu-jenderal-soedirman', 'kategori' => 'SPBU & Parkir',
                'deskripsi' => 'Stasiun pengisian bahan bakar di koridor Jl. Jenderal Soedirman dengan toilet dan minimarket 24 jam.',
                'lat' => -7.4168, 'lon' => 109.2288, 'jam_buka' => '00:00 – 24:00', 'rentang_harga' => 'murah',
                'fasilitas' => ['parkir', 'toilet', 'mushola'], 'kontak' => '-',
                'rating_awal' => 4.2, 'status' => 'draft', 'sumber' => 'osm', 'osm_id' => 'node/22881100',
                'foto' => ['spbu_soedirman.jpg', 'Survei Lapangan Arahin'],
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

            PoiFoto::updateOrCreate(
                ['poi_id' => $poi->id, 'berkas' => $p['foto'][0]],
                ['atribusi' => $p['foto'][1], 'utama' => true, 'urutan' => 1, 'lebar' => 1200, 'tinggi' => 900]
            );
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

    /** 4 rilis dataset (ERD: RILIS — changelog + area_ids, tanpa tabel rilis_item). */
    private function seedRilis(): void
    {
        $data = [
            ['versi' => 1, 'changelog' => 'Rilis awal kurasi POI Purwokerto: 2 titik published dan 1 area offline kota.',
             'area_ids' => [1], 'jumlah_poi' => 2, 'jumlah_area' => 1,
             'ukuran_byte' => 5242880, 'hash_mapdata' => 'sha256:1a2b3c4d...aa11', 'status' => 'ditarik',
             'dibuat_oleh' => 'Nadia Kusuma', 'dibuat_pada' => now()->subDays(20), 'diaktifkan_pada' => now()->subDays(20)],
            ['versi' => 2, 'changelog' => 'Penambahan koridor pusat kota, Stasiun Purwokerto, dan area offline kabupaten.',
             'area_ids' => [1, 2], 'jumlah_poi' => 3, 'jumlah_area' => 2,
             'ukuran_byte' => 10485760, 'hash_mapdata' => 'sha256:2b3c4d5e...bb22', 'status' => 'ditarik',
             'dibuat_oleh' => 'Bagas Wijaya', 'dibuat_pada' => now()->subDays(14), 'diaktifkan_pada' => now()->subDays(14)],
            ['versi' => 3, 'changelog' => 'Pembaruan data Lokawisata Baturraden, Stasiun Purwokerto, dan Society Coffee House.',
             'area_ids' => [1, 2], 'jumlah_poi' => 3, 'jumlah_area' => 2,
             'ukuran_byte' => 17301504, 'hash_mapdata' => 'sha256:4d19a08b...11e4', 'status' => 'ditarik',
             'dibuat_oleh' => 'Raka Pratama', 'dibuat_pada' => now()->subDays(5), 'diaktifkan_pada' => now()->subDays(5)],
            ['versi' => 4, 'changelog' => 'Penambahan koridor Bung Karno, kurasi 5 titik kuliner Purwokerto, dan pembaruan profil kecepatan arteri.',
             'area_ids' => [1, 2, 3], 'jumlah_poi' => 10, 'jumlah_area' => 3,
             'ukuran_byte' => 48234496, 'hash_mapdata' => 'sha256:9f84c2e1...7b3a', 'status' => 'aktif',
             'dibuat_oleh' => 'Bagas Wijaya', 'dibuat_pada' => now()->subDays(2), 'diaktifkan_pada' => now()->subDays(2)],
        ];

        foreach ($data as $r) {
            Rilis::updateOrCreate(['versi' => $r['versi']], $r);
        }
    }

    /** Konfigurasi tunggal (ERD: PENGATURAN) — kelompok kecepatan, rute, dan app. */
    private function seedPengaturan(): void
    {
        $kecepatan = [
            ['primary',     'Jalan Arteri Utama (Jl. Jend. Soedirman / Raya Baturraden)', 42],
            ['secondary',   'Jalan Kolektor (Jl. Bung Karno / Prof. Dr. Suharso)',        34],
            ['tertiary',    'Jalan Penghubung Kecamatan',                                 28],
            ['residential', 'Jalan Permukiman & Lingkungan',                              20],
        ];

        foreach ($kecepatan as [$kelas, $label, $km]) {
            Pengaturan::simpan($kelas, json_encode(['label' => $label, 'km_per_jam' => $km], JSON_UNESCAPED_UNICODE), 'kecepatan');
        }

        $rute = [
            'batas_detour_menit'  => 10,
            'penalti_belok_detik' => 18,
            'pengali_jam_sibuk'   => 1.25,
            'uji_asal_lat'        => -7.4192,
            'uji_asal_lon'        => 109.2220,
            'uji_tujuan_lat'      => -7.3150,
            'uji_tujuan_lon'      => 109.2289,
        ];

        foreach ($rute as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai, 'rute');
        }

        Pengaturan::simpan('versi_minimum', '1.2.0', 'app');
        Pengaturan::simpan('ai_planner_aktif', '1', 'app');
        Pengaturan::simpan('pengumuman', 'Dataset Rilis v4 aktif: mendukung rute multi-stop Purwokerto & Baturraden secara penuh saat offline.', 'app');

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
            ['nama' => 'Bakso Wonosobo Pak Tarno', 'kategori' => 'Warung Tradisional', 'lat' => -7.4318, 'lon' => 109.2384,
             'catatan' => 'Bakso malang dan mie ayam, buka malam mulai pukul 18.00.',
             'foto_berkas' => 'usulan_bakso_pak_tarno.jpg', 'pengaju' => 'Pengguna #9104'],
            ['nama' => 'Taman Rekreasi Andhang Pangrenan', 'kategori' => 'Taman Kota', 'lat' => -7.4274, 'lon' => 109.2236,
             'catatan' => 'Taman kota dengan jalur jogging dan area bermain anak di tepi Sungai Serayu.',
             'foto_berkas' => 'usulan_andhang_pangrenan.jpg', 'pengaju' => 'ratna.wijaya@email.com'],
        ];

        foreach ($usulan as $u) {
            UsulanPoi::updateOrCreate(
                ['nama' => $u['nama']],
                [
                    'kategori_id' => $kat[$u['kategori']] ?? null,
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
            ['titik_awal' => '-7.4253, 109.2350 (Pasar Wage)', 'titik_tujuan' => '-7.4192, 109.2220 (Stasiun Purwokerto)',
             'jenis' => 'salah_belok', 'catatan' => 'Instruksi belok terlalu cepat sehingga masuk gang buntu.',
             'status' => 'selesai', 'tindakan' => 'perbaikan_poi', 'dilaporkan_pada' => now()->subDays(3),
             'ditutup_pada' => now()->subDays(2)],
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

        if (AuditLog::count() === 0) {
            $admin = User::where('peran', 'operator')->first();
            $editor = User::where('peran', 'editor')->first();
            $verif = User::where('peran', 'verifikator')->first();

            AuditLog::insert([
                ['admin_id' => $admin->id, 'admin_nama' => $admin->name, 'peran' => 'operator', 'aksi' => 'publish', 'entitas' => 'rilis',
                 'entitas_id' => 4, 'nilai_lama' => '{"status":"draf"}', 'nilai_baru' => '{"status":"aktif","versi":4}',
                 'alamat_ip' => '103.144.12.8', 'waktu' => now()->subDays(2)],
                ['admin_id' => $editor->id, 'admin_nama' => $editor->name, 'peran' => 'editor', 'aksi' => 'create', 'entitas' => 'poi',
                 'entitas_id' => 7, 'nilai_lama' => null, 'nilai_baru' => '{"nama":"Quattro Cafe Purwokerto","status":"draft"}',
                 'alamat_ip' => '103.144.12.19', 'waktu' => now()->subDays(2)->addHour()],
                ['admin_id' => $verif->id, 'admin_nama' => $verif->name, 'peran' => 'verifikator', 'aksi' => 'update', 'entitas' => 'laporan_rute',
                 'entitas_id' => 2, 'nilai_lama' => '{"status":"baru"}', 'nilai_baru' => '{"status":"diproses","tindakan":"override"}',
                 'alamat_ip' => '103.144.12.24', 'waktu' => now()->subDays(3)],
            ]);
        }
    }
}