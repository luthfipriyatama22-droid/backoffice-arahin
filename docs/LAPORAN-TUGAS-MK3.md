# Laporan Tugas MK-3 — Dasbor Admin ARAHIN (CRUD & Login)

Dokumen ini menjelaskan bagaimana proyek **ARAHIN — Dasbor Admin** memenuhi setiap
ketentuan tugas MK-3, termasuk pemetaan ERD MK-1 ke tabel fisik, kolom teknis yang
ditambahkan, dan bukti pengujian.

| Item | Keterangan |
|---|---|
| Nama aplikasi | ARAHIN — Dasbor Admin CRUD & Manajemen Rilis Dataset |
| Folder proyek | `D:\MK 3-B\CRUDPSAS\navigation` |
| Stack | Laravel 12 (PHP 8.2), Blade, SQLite |
| Database | `database/database.sqlite` (20 tabel) |
| Akun demo | `raka@arahin.id` / `password` (superadmin) |

---

## 1. Ketentuan tugas dan status pemenuhan

| # | Ketentuan pada brief | Status | Bukti / letak |
|---|---|---|---|
| 1 | Memakai ERD final hasil normalisasi 3NF dari MK-1 | ✅ | Seluruh tabel mengikuti `ERD.md` MK-1 (lihat §2 dokumen ini) |
| 2 | Nama tabel, nama kolom, dan relasi **sama dengan ERD MK-1** | ✅ | `ADMIN_USER`, `KATEGORI`, `POI`, `POI_FOTO`, `AREA_OFFLINE`, `RILIS`, `PENGATURAN`, `OVERRIDE_EDGE`, `USULAN_POI`, `LAPORAN_RUTE`, `AUDIT_LOG` — lihat §3 |
| 3 | Minimal 2 tabel berelasi (punya foreign key) sebagai fokus CRUD + tabel pengguna untuk login | ✅ | Fokus CRUD: **POI** dan **KATEGORI** (`poi.kategori_id → kategori.id`) + **ADMIN_USER** untuk login |
| 4 | CRUD: tampil daftar, tambah, ubah, hapus | ✅ | `/poi` dan `/kategori` — `PoiController`, `KategoriController` |
| 5 | Validasi input di sisi server | ✅ | `$request->validate()` pada setiap aksi tulis + aturan tambahan (BBox, publish) |
| 6 | Konfirmasi sebelum menghapus | ✅ | `onsubmit="return confirm(...)"` pada tombol Hapus kedua tabel |
| 7 | Tabel kedua menampilkan data relasinya (mis. nama dari tabel pertama) | ✅ | Kolom **Kategori** pada daftar POI menampilkan `kategori.nama` + warna kategori |
| 8 | Form memilih relasi dari daftar pilihan, bukan mengetik id | ✅ | `<select name="kategori_id">` pada editor POI (dropdown) |
| 9 | Login & logout memakai session | ✅ | `AuthController` + middleware `auth` (session driver `database`) |
| 10 | Password disimpan sebagai hash | ✅ | Cast `'password' => 'hashed'` pada `App\Models\User` |
| 11 | Seluruh halaman backoffice hanya bisa dibuka setelah login | ✅ | Semua route dasbor di dalam `Route::middleware('auth')->group(...)` |
| 12 | Tersedia satu akun admin demo | ✅ | `raka@arahin.id` / `password` (seeder `ArahinSeeder::seedAdmin`) |
| 13 | Data contoh realistis minimal **10 baris** pada setiap tabel fokus | ✅ | **KATEGORI = 12 baris**, **POI = 14 baris** (+14 `poi_foto`) |

Catatan: selain akun demo utama, seeder membuat 3 akun tambahan (editor, verifikator,
operator) **hanya untuk mendemonstrasikan RBAC** pada layar *Akun Admin*. Tugas tetap
terpenuhi karena akun demo utama tersedia dan siap dipakai.

---

## 2. ERD yang dipakai (MK-1) dan ERD implementasi

Proyek mengikuti **ERD Dasbor MK-1** (`D:\MK-1A\ERD.md`, 11 entitas). Diagram berikut
adalah bentuk final yang benar-benar dijalankan di database (kolom teknis ditandai `*`):

```mermaid
erDiagram
    ADMIN_USER ||--o{ POI : "membuat"
    ADMIN_USER ||--o{ RILIS : "menerbitkan"
    ADMIN_USER ||--o{ USULAN_POI : "memutuskan"
    ADMIN_USER ||--o{ LAPORAN_RUTE : "menutup"
    ADMIN_USER ||--o{ OVERRIDE_EDGE : "membuat"
    ADMIN_USER ||--o{ PENGATURAN : "mengubah"
    ADMIN_USER ||--o{ AUDIT_LOG : "menghasilkan"
    KATEGORI   ||--o{ POI : "mengelompokkan"
    POI        ||--|{ POI_FOTO : "memiliki"
    POI        ||--o{ USULAN_POI : "menjadi hasil"
    AREA_OFFLINE ||..o{ RILIS : "area_ids (JSON)"

    ADMIN_USER {
        INTEGER id PK
        TEXT surel UK
        TEXT peran
        TEXT name
        TEXT password
        INTEGER aktif
    }
    KATEGORI {
        INTEGER id PK
        TEXT nama
        TEXT grup
    }
    POI {
        INTEGER id PK
        TEXT slug UK
        INTEGER kategori_id FK
        TEXT status
    }
    POI_FOTO {
        INTEGER id PK
        INTEGER poi_id FK
        INTEGER utama
    }
    AREA_OFFLINE {
        INTEGER id PK
        TEXT nama
        TEXT berkas
    }
    RILIS {
        INTEGER id PK
        INTEGER versi UK
        TEXT status
        TEXT changelog
        TEXT area_ids
    }
    PENGATURAN {
        TEXT kelompok PK
        TEXT kunci PK
        TEXT nilai
    }
    OVERRIDE_EDGE {
        INTEGER id PK
        TEXT tipe
    }
    USULAN_POI {
        INTEGER id PK
        TEXT status
        INTEGER poi_id_hasil FK
    }
    LAPORAN_RUTE {
        INTEGER id PK
        TEXT jenis
        TEXT status
    }
    AUDIT_LOG {
        INTEGER id PK
        INTEGER admin_id FK
        TEXT waktu
    }
```

---

## 3. Pemetaan ERD → tabel fisik

| Entitas ERD MK-1 | Tabel di database | File migrasi | Status |
|---|---|---|---|
| `ADMIN_USER` | `admin_user` | `0001_01_01_000000_create_users_table.php`, `2026_11_26_000001_add_peran_to_users_table.php` | ✅ |
| `KATEGORI` | `kategori` | `2026_11_26_000002_create_arahin_tables.php` | ✅ |
| `POI` | `poi` | idem | ✅ |
| `POI_FOTO` | `poi_foto` | idem | ✅ |
| `AREA_OFFLINE` | `area_offline` | idem | ✅ |
| `RILIS` | `rilis` | idem | ✅ |
| `PENGATURAN` | `pengaturan` | idem | ✅ |
| `OVERRIDE_EDGE` | `override_edge` | idem | ✅ |
| `USULAN_POI` | `usulan_poi` | idem | ✅ |
| `LAPORAN_RUTE` | `laporan_rute` | idem | ✅ |
| `AUDIT_LOG` | `audit_log` | idem | ✅ |

Kunci asing yang aktif:

- `poi.kategori_id → kategori.id`
- `poi_foto.poi_id → poi.id` (cascade delete)
- `audit_log.admin_id → admin_user.id` (null on delete, agar jejak audit tidak hilang)
- `usulan_poi.poi_id_hasil → poi.id` (logis, tanpa constraint keras)
- `rilis.area_ids` menyimpan daftar id `area_offline` dalam bentuk JSON (sesuai ERD §4:
  tabel `rilis_area` tidak dibuat)

Aturan integritas yang ditegakkan (ERD §3):

1. **Kategori tidak boleh dihapus bila masih dipakai POI** → server menolak dengan pesan
   `Kategori "X" tidak bisa dihapus: masih dipakai oleh N POI`.
2. **POI selalu punya tepat satu foto utama** (`poi_foto.utama = 1`).
3. **Soft delete POI** (`poi.dihapus_pada`), bukan `DELETE`, agar rujukan rute lama aman.

---

## 4. Fokus CRUD: POI dan KATEGORI

Dipilih karena keduanya **berelasi langsung** (`poi.kategori_id` → `kategori.id`, 1:N).

### 4.1 KATEGORI — `/kategori`

| Aksi | Route | Controller |
|---|---|---|
| Daftar | `GET /kategori` | `KategoriController@index` |
| Tambah | `POST /kategori` | `@store` |
| Ubah | `PUT /kategori/{kategori}` | `@update` |
| Hapus | `DELETE /kategori/{kategori}` | `@destroy` |
| Aktif/nonaktif | `POST /kategori/{kategori}/toggle` | `@toggle` |

- Validasi server: `nama` wajib + unik, `grup` ∈ {tujuan, singgah, mobilitas}, `ikon` wajib,
  `warna` wajib berformat `#RRGGBB`, `urutan` integer ≥ 0.
- Hapus memakai konfirmasi; ditolak bila kategori masih dipakai POI.
- Pemilih warna: kotak warna native (geser) + 10 palet cepat + kolom kode hex yang tersinkron.

### 4.2 POI — `/poi`

| Aksi | Route | Controller |
|---|---|---|
| Daftar + filter | `GET /poi` | `PoiController@index` |
| Tambah | `POST /poi` | `@store` |
| Ubah | `PUT /poi/{poi}` | `@update` |
| Hapus | `DELETE /poi/{poi}` | `@destroy` (soft delete) |
| Publikasi | `POST /poi/{poi}/publikasi` | `@publish` |
| Gabung duplikat | `POST /poi/{poi}/gabung` | `@merge` |

- **Data relasi ditampilkan**: kolom *Kategori* pada tabel daftar POI menampilkan nama
  dan warna kategori (hasil join Eloquent `$poi->kategori`).
- **Relasi dipilih dari dropdown**: editor POI memakai `<select name="kategori_id">`,
  bukan input id manual.
- **Validasi server**: `nama` wajib, `kategori_id` wajib & harus ada di tabel kategori,
  `deskripsi` maks. 300 karakter, `lat`/`lon` numerik dan wajib di dalam BBox Banyumas,
  `rentang_harga` ∈ {murah, sedang, mahal}, foto maks. 4 MB (jpg/jpeg/png/webp/gif).
- **Konfirmasi hapus**: `confirm('Hapus POI ...? (soft delete)')`.
- **Unggah foto**: berkas disimpan ke `public/uploads/poi/`, dicatat di `poi_foto`
  (`berkas`, `atribusi`, `utama`), dan ditampilkan sebagai thumbnail pada daftar POI.
- Aturan publikasi: wajib punya deskripsi **dan** minimal satu foto.

---

## 5. Autentikasi dan hak akses

Ada **tiga jalur masuk**:

**1. Surel + kata sandi + PIN 2FA** (`POST /login` → `POST /login/pin`)

- Tahap 1 memeriksa surel & kata sandi (`Hash::check`). Akun nonaktif dan akun yang
  belum verifikasi email ditolak dengan pesan masing-masing.
- Tahap 2 menampilkan jendela **PIN 6 digit**; login baru selesai setelah PIN cocok
  (`Auth::login()` + `regenerate()`). Salah PIN maksimal 5 kali, PIN kedaluwarsa 5 menit.
- **PIN bersifat opsional**: akun yang belum punya PIN langsung masuk setelah kata sandi
  benar. Pendaftaran mandiri tidak meminta PIN; superadmin dapat menambahkannya lewat
  layar Akun Admin bila 2FA ingin diaktifkan untuk akun tersebut.

**2. Masuk dengan Google** (`GET /auth/google` → `/auth/google/callback`)

- OAuth 2.0 Authorization Code memakai HTTP client Laravel (tanpa paket tambahan).
- Surel Google yang sudah terdaftar ditautkan ke akun admin (`google_id` disimpan);
  surel baru didaftarkan otomatis sebagai **Editor Data**.
- Kredensial diisi di `.env` (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`,
  `GOOGLE_REDIRECT_URI`). Bila belum diisi, tombol memberi pesan bahwa login Google
  belum aktif — aplikasi tetap berjalan normal.
- Panduan lengkap: `docs/SETUP-GOOGLE-LOGIN.md`; cek status dengan `php artisan google:cek`
  (menampilkan Redirect URI persis yang harus didaftarkan).

**3. Pendaftaran mandiri dengan verifikasi email** (`POST /register`)

- Akun dibuat dengan status **belum aktif** + kode 6 digit (hash) berlaku 10 menit.
- Kode dikirim lewat email (Gmail SMTP atau `MAIL_MAILER=log` saat uji lokal).
- Halaman `/register/verifikasi` menerima kode: maks. 5 percobaan, ada *Kirim ulang kode*.
- Setelah kode benar → `aktif = true`, kode dihapus, lalu pengguna masuk lewat jalur 1.

Poin lain:

- Logout: `POST /logout` → `Auth::logout()` + `session()->invalidate()`.
- Kata sandi dan PIN disimpan dengan `Hash::make()` (cast `hashed`), bukan teks biasa.
- Semua route dasbor berada di dalam `Route::middleware('auth')->group(...)`; membuka
  URL langsung tanpa login akan dialihkan ke `/login`.
- RBAC per peran (superadmin / editor / verifikator / operator) ditegakkan **di server**
  (`abort_unless` pada `Controller::izinkan`), bukan hanya menyembunyikan tombol.

**Akun demo:** `raka@arahin.id` — kata sandi `password` — PIN `123456`.

| Surel | Peran | PIN 2FA |
|---|---|---|
| raka@arahin.id | superadmin | `123456` |
| nadia@arahin.id | editor | `123456` |
| dimas@arahin.id | verifikator | `123456` |
| bagas@arahin.id | operator | `123456` |

---

## 6. Data contoh (seeder)

Dijalankan lewat `php artisan migrate:fresh --seed` → `Database\Seeders\ArahinSeeder`.

| Tabel | Jumlah baris | Keterangan |
|---|---:|---|
| `kategori` | **12** | Fokus CRUD — melebihi syarat 10 |
| `poi` | **14** | Fokus CRUD — melebihi syarat 10 |
| `poi_foto` | 14 | Satu foto utama per POI |
| `admin_user` | 4 | 1 akun demo per peran (RBAC) |
| `rilis` | 4 | v1–v3 ditarik, v4 aktif |
| `pengaturan` | 14 | Kelompok kecepatan (4), rute (7), app (3) |
| `area_offline` | 3 | `.pmtiles` Purwokerto & Banyumas |
| `override_edge` | 3 | Tutup jalan, larang moda, paksa arah |
| `usulan_poi` | 4 | Antrean moderasi |
| `laporan_rute` | 3 | Laporan navigasi lapangan |
| `trayek` | 2 | Trans Banyumas koridor 1–2 |
| `audit_log` | 3 | Contoh jejak perubahan awal |

Data bersifat realistis untuk wilayah Purwokerto–Banyumas (nama tempat, koordinat,
jam buka, tarif, dan tag OpenStreetMap yang wajar).

---

## 7. Kolom teknis dan penyesuaian struktur (dijelaskan)

Sesuai brief, kolom teknis boleh ditambahkan **asalkan dijelaskan**. Berikut daftar
lengkapnya beserta alasannya.

| Tabel | Kolom | Jenis | Alasan |
|---|---|---|---|
| `admin_user` | `password` | teknis | Hash kata sandi untuk login (nullable karena akun Google tidak punya sandi lokal) |
| `admin_user` | `pin` | teknis | Hash PIN 6 digit — faktor kedua (2FA) saat login, diubah di layar Akun Admin |
| `admin_user` | `google_id` | teknis | ID akun Google (`sub`) untuk login OAuth |
| `admin_user` | `kode_verifikasi` | teknis | Hash kode 6 digit verifikasi email saat pendaftaran |
| `admin_user` | `kode_kedaluwarsa_pada` | teknis | Batas waktu kode verifikasi (10 menit) |
| `admin_user` | `percobaan_verifikasi` | teknis | Penghitung percobaan memasukkan kode (maks. 5) |
| `admin_user` | `remember_token` | teknis | Fitur "ingat saya" bawaan Laravel |
| `admin_user` | `created_at`, `updated_at` | teknis | Standar Eloquent |
| `admin_user` | `aktif` | domain | Menonaktifkan akun tanpa menghapus jejak audit |
| `admin_user` | `name` | domain | Nama tampilan admin pada sidebar & audit log |
| `poi` | `dibuat_pada`, `diubah_pada`, `dihapus_pada` | teknis | Pengganti `created_at`/`updated_at` + penanda soft delete |
| `poi` | `nama`, `deskripsi`, `lat`, `lon`, `jam_buka`, `rentang_harga`, `fasilitas`, `kontak`, `rating_awal`, `tag`, `sumber`, `osm_id`, `merged_ke` | domain | Atribut lengkap POI sesuai dokumen CRUD ARAHIN §5; ERD MK-1 hanya memuat atribut kunci |
| `kategori` | `ikon`, `warna`, `urutan`, `osm_tag`, `aktif` | domain | Kebutuhan tampilan peta & kurasi kategori |
| `poi_foto` | `berkas`, `lebar`, `tinggi`, `atribusi`, `urutan` | domain | Berkas foto unggahan + atribusi OSM |
| `rilis` | `jumlah_poi`, `jumlah_area`, `ukuran_byte`, `hash_mapdata`, `dibuat_oleh`, `dibuat_pada`, `diaktifkan_pada` | domain/teknis | Metadata artefak rilis (pemeriksaan & unduhan) |
| `pengaturan` | `diubah_oleh`, `diubah_pada` | teknis | Jejak siapa terakhir mengubah konfigurasi |
| `audit_log` | `admin_nama`, `peran`, `aksi`, `entitas`, `entitas_id`, `nilai_lama`, `nilai_baru`, `alamat_ip` | domain | Isi jejak audit (ERD hanya memuat kolom kunci) |

Tabel infrastruktur bawaan Laravel (`migrations`, `sessions`, `cache`, `cache_locks`,
`jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`) **bukan bagian domain**
dan tidak termasuk ERD; tabel ini diperlukan framework untuk session, antrean, dan cache.

### 7.1 Perubahan yang dilakukan agar sesuai ERD

| Sebelum | Sesudah (mengikuti ERD) |
|---|---|
| tabel `users`, kolom `email` | tabel `admin_user`, kolom `surel` |
| `audit_log.user_id` | `audit_log.admin_id` (FK ke `admin_user`) |
| `rilis.catatan` | `rilis.changelog` |
| (tidak ada) | `rilis.area_ids` (JSON daftar area offline) |
| 3 tabel terpisah: `profil_kecepatan`, `pengaturan_rute`, `pengaturan_app` | 1 tabel `pengaturan(kelompok, kunci, nilai)` |
| tabel `rilis_item` | dihapus (changelog + `area_ids` pada `rilis`) |
| `poi.kategori_id` boleh NULL | `poi.kategori_id` NOT NULL + hapus kategori ditolak bila terpakai |

---

## 8. Cara menjalankan

```bash
cd "D:\MK 3-B\CRUDPSAS\navigation"
composer install
cp .env.example .env          # bila .env belum ada
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` → diarahkan ke halaman masuk.

**Login:** `raka@arahin.id` / `password`

---

## 9. Koneksi database

Aplikasi sudah terhubung ke database (bukan data palsu/hardcode). Semua halaman membaca
dan menulis ke tabel nyata.

- Driver: **SQLite** (`DB_CONNECTION=sqlite` pada `.env`)
- Berkas: `database/database.sqlite` (20 tabel)
- Verifikasi cepat:

```bash
php artisan db:show          # menampilkan koneksi + daftar tabel
php artisan db:table poi     # struktur tabel poi
```

Bila ingin dipindah ke MySQL (mis. XAMPP):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arahin
DB_USERNAME=root
DB_PASSWORD=
```

lalu `php artisan migrate:fresh --seed`. Skema tidak memakai fitur khusus SQLite,
sehingga dapat dipindahkan tanpa perubahan kode.

---

## 10. Bukti pengujian (dijalankan langsung pada aplikasi)

| Skenario | Hasil |
|---|---|
| Login dengan `raka@arahin.id` / `password` | ✅ lanjut ke jendela PIN 2FA |
| PIN benar (`123456`) | ✅ masuk ke `/dashboard` |
| Pendaftaran akun baru | ✅ akun dibuat **belum aktif**, kode 6 digit terkirim ke log/email |
| Kode verifikasi salah | ✅ ditolak: *"Kode verifikasi tidak sesuai. Sisa percobaan: 4x."* |
| Kode verifikasi benar | ✅ akun aktif, kode dihapus, diarahkan ke halaman masuk |
| Login setelah verifikasi (sandi + PIN) | ✅ masuk ke `/dashboard` |
| Tombol **Masuk dengan Google** tanpa kredensial | ✅ kembali ke login dengan pesan "Login Google belum aktif" |
| Tombol aksi Akun Admin | ✅ hanya dua ikon seperti Daftar POI: **pensil** (panel sunting: nama, surel, peran, status, sandi, PIN) dan **tong sampah** (hapus); baris akun sendiri tanpa ikon hapus |
| Halaman dasbor tanpa login | ✅ dialihkan ke `/login` |
| Tambah kategori + pilih warna dari palet | ✅ tersimpan (`#8C682B`), muncul di kartu |
| Ubah kategori (nama + warna) | ✅ tersimpan |
| Hapus kategori tanpa POI | ✅ terhapus |
| Hapus kategori yang masih dipakai POI | ✅ ditolak dengan pesan jelas |
| Tambah POI + unggah foto | ✅ tersimpan, thumbnail tampil, `poi_foto` terisi |
| Ubah POI + ganti foto | ✅ foto baru jadi `utama`, hanya satu `utama` aktif |
| Publikasi POI | ✅ status berubah `published` |
| Hapus POI | ✅ soft delete, hilang dari daftar |
| Ubah profil kecepatan (tabel `pengaturan`) | ✅ tersimpan, ETA uji rute ikut berubah |
| Semua 12 halaman dasbor | ✅ HTTP 200 tanpa error |

---

## 11. Struktur berkas penting

```
app/
  Http/Controllers/   Auth, Google, Dashboard, Poi, PoiFoto, Kategori, Rilis, AreaOffline,
                      Kalibrasi, UsulanPoi, LaporanRute, AdminUser, AuditLog, Pengaturan
  Mail/KodeVerifikasiMail.php   Email kode verifikasi pendaftaran
  Models/             User(admin_user), Kategori, Poi, PoiFoto, Rilis, AreaOffline,
                      Pengaturan, OverrideEdge, UsulanPoi, LaporanRute, AuditLog, Trayek
  Services/AuditService.php     Pencatat audit log
  Support/Peran.php             Peta hak akses (RBAC)
  Support/Geo.php               BBox & haversine
database/
  migrations/         Skema sesuai ERD MK-1 + kolom teknis (PIN, Google, verifikasi)
  seeders/ArahinSeeder.php      Data contoh (12 kategori, 14 POI, dst.)
resources/views/
  arahin/*.blade.php            Layar dasbor
  auth/login.blade.php          Halaman masuk (sandi + tombol Google + modal PIN)
  auth/verifikasi-email.blade.php   Halaman input kode verifikasi email
  emails/kode-verifikasi.blade.php  Template email kode verifikasi
routes/web.php                  Seluruh route + middleware auth
docs/LAPORAN-TUGAS-MK3.md       Dokumen ini
```