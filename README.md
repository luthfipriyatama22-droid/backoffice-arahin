# ARAHIN — Dasbor Admin (CRUD & Manajemen Rilis Dataset)

Dasbor admin berbasis **Laravel 12** untuk mengelola lapisan **ARAHIN di atas OpenStreetMap**:
POI, kategori, foto, area offline, rilis dataset, kalibrasi rute, moderasi, akun & audit log.

Desain antarmuka mengikuti mockup **`arahin_dasbor_admin_crud_manajemen_rilis_dataset`**
(frosted glass, font Plus Jakarta Sans, palet forest/cream/terracotta, sidebar bergrup + topbar),
dan domain data mengikuti dokumen **CRUD ARAHIN** (§3 peran, §5 skema, §6 CRUD, §9 integritas).

## Menjalankan

```bash
composer install
cp .env.example .env          # bila belum ada
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` → diarahkan ke halaman masuk.

## Akun demo (kata sandi: `password`, PIN 2FA: `123456`)

Akun demo utama: **`raka@arahin.id`**. Tiga akun lain hanya untuk mendemokan RBAC.
Akun hasil seeder memakai verifikasi 2 tahap (**Surel + Kata Sandi**, lalu **PIN 6 digit**).
Akun yang tidak punya PIN (mis. hasil pendaftaran mandiri) cukup masuk dengan kata sandi;
PIN bersifat opsional dan diatur superadmin di layar **Akun Admin**.

| Surel | Peran | PIN 2FA |
|---|---|---|
| raka@arahin.id | superadmin | `123456` |
| nadia@arahin.id | editor | `123456` |
| dimas@arahin.id | verifikator | `123456` |
| bagas@arahin.id | operator | `123456` |

### Login dengan Google (opsional)

Halaman masuk juga menyediakan tombol **Masuk dengan Google** (OAuth 2.0 Authorization
Code). Isi `.env` berikut agar aktif:

```env
GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=xxxx
GOOGLE_REDIRECT_URI=
```

Daftarkan **Authorized redirect URI** di Google Cloud Console
(*APIs & Services → Credentials → OAuth 2.0 Client ID*, tipe *Web application*):

```
http://127.0.0.1:8000/auth/google/callback
```

Surel Google yang sudah terdaftar sebagai admin akan ditautkan otomatis; surel baru
didaftarkan sebagai **Editor Data**. Selama kredensial belum diisi, tombol tersebut
menampilkan pesan bahwa login Google belum aktif.

**Panduan langkah demi langkah (Google Cloud Console): [`docs/SETUP-GOOGLE-LOGIN.md`](docs/SETUP-GOOGLE-LOGIN.md).**
Cek status konfigurasi kapan saja:

```bash
php artisan google:cek
```

Perintah itu menampilkan apakah kredensial sudah terisi dan **Redirect URI persis** yang
harus didaftarkan di Google Cloud Console.

### Verifikasi email saat mendaftar

Pendaftaran tidak langsung mengaktifkan akun: sistem mengirim **kode 6 digit** ke surel
pendaftar (berlaku 10 menit, maks. 5 percobaan, tersedia *Kirim ulang kode*), dan akun
baru aktif setelah kode dimasukkan di `/register/verifikasi`.

Untuk mengirim lewat **Gmail**, isi `.env` (perlu App Password 16 karakter dari akun
Google yang 2-Step Verification-nya aktif):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_SCHEME=tls
MAIL_USERNAME=alamatanda@gmail.com
MAIL_PASSWORD=xxxxxxxxxxxxxxxx
MAIL_FROM_ADDRESS="alamatanda@gmail.com"
```

Dengan `MAIL_MAILER=log` (bawaan), kode verifikasi **tidak dikirim ke Gmail** — isi email
hanya ditulis ke `storage/logs/laravel.log`. Supaya pendaftaran tetap bisa diselesaikan
tanpa SMTP, halaman `/register/verifikasi` **menampilkan kodenya sendiri** (kotak
"Mode pengembangan") dan mengisikannya otomatis ke 6 kotak kode; cukup klik
**Verifikasi & Aktifkan Akun**. Kodenya juga bisa diambil lewat terminal:

```bash
php artisan kode:verifikasi                    # kode terakhir (siapa pun)
php artisan kode:verifikasi nama@gmail.com     # kode terakhir untuk surel tertentu
```

> Pengingat mode pengembangan hanya muncul ketika `MAIL_MAILER=log`. Begitu SMTP aktif
> (`MAIL_MAILER=smtp`), kode **tidak lagi ditampilkan** di halaman dan hanya dikirim ke email.

> Jadi bila pendaftar tidak menerima email, itu bukan bug: penyebab paling umum adalah
> `MAIL_MAILER` masih `log`. Blok SMTP Gmail sudah disiapkan (dikomentari) di `.env`;
> hapus tanda `#`-nya, isi App Password, lalu `php artisan config:clear`.

Agar pengiriman sungguhan berhasil, urutannya wajib begini:

1. Aktifkan **2-Step Verification** pada akun Google pengirim.
2. Buat **App Password** 16 huruf di <https://myaccount.google.com/apppasswords>
   (jangan pakai kata sandi Gmail biasa — akan ditolak).
3. Isi `MAIL_USERNAME` dan `MAIL_PASSWORD` (App Password) di `.env`, aktifkan `MAIL_MAILER=smtp`.
4. `php artisan config:clear`, lalu uji daftar akun baru dari `/register`.

## Perubahan data & database SQLite

Seluruh aksi tulis dasbor (tambah/ubah/hapus POI, kategori, akun, rilis, laporan, dst.)
**langsung mengubah berkas `database/database.sqlite`** — tidak ada penyimpanan terpisah.

> **Penting soal `DB_DATABASE`.** Untuk SQLite, `DB_DATABASE` adalah **lokasi berkas**,
> bukan nama database seperti pada MySQL. Menulis `DB_DATABASE=arahin` membuat Laravel
> mencari berkas bernama `arahin` dan muncul error
> `Database file at path [arahin] does not exist`. Biarkan baris itu **dikosongkan**
> (atau dihapus) agar memakai `database/database.sqlite` bawaan proyek. Setelah mengubah
> `.env`, wajib `php artisan config:clear` dan **restart** `php artisan serve`.

Cara membuktikannya sendiri:

```bash
# Ringkas jumlah baris tiap tabel
php artisan db:show
php artisan db:table kategori      # isi tabel kategori

# Baca langsung berkasnya (contoh: ubah nama kategori di dasbor, lalu)
php -r "$p=new PDO('sqlite:database/database.sqlite');
  foreach ($p->query('SELECT id,nama,warna FROM kategori ORDER BY id DESC LIMIT 5') as $r) print_r($r);"
```

**Cek langsung di SQLite (VS Code).** Berkas databasenya ada di `database/database.sqlite`.

1. Klik `database/database.sqlite` di panel Explorer → terbuka sebagai tabel (ekstensi
   **SQLite Viewer**). Klik nama tabel di kiri untuk melihat barisnya.
2. Untuk menulis query: klik kanan berkas → **Open Database**, lalu `Ctrl+Shift+P` →
   **SQLite: New Query**, tulis query dan jalankan.

Contoh query yang sering dipakai saat demo:

```sql
SELECT * FROM kategori ORDER BY id;
SELECT id, nama, status, dihapus_pada FROM poi ORDER BY id DESC LIMIT 10;
SELECT * FROM poi WHERE dihapus_pada IS NOT NULL;          -- POI yang dihapus lembut
SELECT * FROM audit_log ORDER BY id DESC LIMIT 20;         -- jejak setiap aksi
SELECT COUNT(*) FROM poi WHERE status = 'published';
```

**Alternatif tanpa VS Code:** aplikasi **DB Browser for SQLite** (buka berkasnya, klik
tab *Browse Data*), atau langsung lewat PHP seperti contoh perintah di atas.

Beberapa perilaku sengaja dirancang seperti ini:

| Aksi di dasbor | Yang terjadi di database |
|---|---|
| Tambah/ubah kategori | baris `kategori` bertambah / nilainya berubah |
| Hapus kategori | panel **Pindahkan & hapus**: POI dipindahkan ke kategori pengganti, lalu baris kategori **benar-benar dihapus** |
| Tambah/ubah POI | baris `poi` bertambah / berubah (slug dibuat otomatis, status awal `draft`) |
| Hapus POI | baris `poi` **benar-benar dihapus** bersama baris `poi_foto` dan berkas fotonya di `public/uploads/poi` |
| Unggah foto POI | baris baru di `poi_foto` + berkas di `public/uploads/poi` |
| Semua aksi tulis & login | baris baru di `audit_log` (nilai lama + baru, IP, waktu) |

## Kesesuaian dengan ERD MK-1 (tugas MK-3)

Skema, fokus CRUD, dan bukti pemenuhan setiap ketentuan tugas dijelaskan pada
**[`docs/LAPORAN-TUGAS-MK3.md`](docs/LAPORAN-TUGAS-MK3.md)**.

Untuk keperluan presentasi/tanya jawab tersedia ringkasan siap cetak:
**[`docs/Catatan-Penjelasan-MK-3.docx`](docs/Catatan-Penjelasan-MK-3.docx)** (versi PDF juga disertakan) —
berisi penjelasan versi Laravel, cara koneksi database, struktur & relasi tabel, normalisasi 3NF,
alur CRUD, autentikasi, cara menjalankan, serta kemungkinan pertanyaan penguji beserta jawabannya.

Ringkas: tabel mengikuti ERD MK-1 (`admin_user`, `kategori`, `poi`, `poi_foto`,
`area_offline`, `rilis`, `pengaturan`, `override_edge`, `usulan_poi`, `laporan_rute`,
`audit_log`); fokus CRUD = **POI + KATEGORI**; data contoh 12 kategori & 14 POI.
Database: SQLite di `database/database.sqlite`.

## Modul dasbor (sesuai sidebar mockup)

| Layar | Route | Keterangan |
|---|---|---|
| Ringkasan | `/dashboard` | KPI, sebaran per kategori, rilis aktif, audit terbaru |
| Daftar POI | `/poi` | CRUD, publish, hapus permanen, gabung duplikat, drawer editor + pratinjau kartu |
| Peta Sebaran | `/peta` | Peta OpenStreetMap interaktif (Leaflet), sebaran POI, validasi BBox, deteksi duplikat <100 m |
| Kategori POI | `/kategori` | CRUD, urutan, aktif/nonaktif, hapus dengan memindahkan POI ke kategori pengganti |
| Rilis Dataset vN | `/rilis` | Pemeriksaan pra-rilis, terbitkan, rollback, unduh artefak |
| Area Offline | `/area-offline` | Manajemen `.pmtiles`, potong ulang |
| Kalibrasi & Override | `/kalibrasi` | Profil kecepatan, pengaturan rute, uji rute A→B, override graf |
| Usulan POI | `/moderasi` | Setujui → POI draft / tolak |
| Laporan Rute | `/laporan` | Ubah status & tindakan, tutup laporan |
| Akun Admin | `/akun-admin` | Tambah akun (bawah); ikon **pensil** menyunting nama, surel, peran (RBAC), status, kata sandi & PIN 2FA; ikon **tong sampah** menghapus akun |
| Audit Log | `/audit` | Jejak kronologis append-only + ekspor CSV |
| Trayek & Pengaturan | `/pengaturan` | Trayek, versi minimum, pengumuman, saklar AI Planner |

## Peran & hak akses (CRUD ARAHIN §3)

| Aksi | superadmin | editor | verifikator | operator |
|---|:--:|:--:|:--:|:--:|
| CRUD POI / Kategori / Foto | ✔ | ✔ | ✘ | ✘ |
| Moderasi usulan & laporan rute | ✔ | ✘ | ✔ | ✘ |
| Kalibrasi & override graf | ✔ | ✘ | ✘ | ✔ |
| Terbitkan rilis | ✔ | ✘ | ✘ | ✔ |
| Rollback rilis | ✔ | ✘ | ✘ | ✘ |
| Kelola akun admin | ✔ | ✘ | ✘ | ✘ |
| Lihat audit / statistik | ✔ | ✔ | ✔ | ✔ |

Aksi yang tidak berhak ditolak server-side (`403`), bukan hanya disembunyikan di tampilan.

## Aturan yang ditegakkan

- Koordinat POI wajib di dalam **BBox Banyumas** (108.90–109.75 E; -7.75–-7.15 S).
- Peringatan otomatis bila ada POI lain dalam **radius 100 m** (duplikat).
- Publish POI wajib **deskripsi + minimal 1 foto**.
- Hapus POI benar-benar membuang barisnya dari database (beserta baris foto dan berkasnya), sehingga isi database selalu sama dengan daftar di dasbor; filter **Tampilkan POI terhapus** tetap tersedia bila ada baris sisa dari versi sebelumnya (bisa dipulihkan atau dibuang).
- Kategori yang masih dipakai POI dihapus lewat panel **Pindahkan & hapus**: POI dipindahkan lebih dulu ke kategori pengganti, baru baris kategori dibuang dari database.
- Semua dialog persetujuan (hapus POI, kategori, akun, rollback rilis, override) memakai panel konfirmasi bertema dasbor di tengah layar, bukan `confirm()` bawaan browser.
- Rilis ditolak tanpa **changelog**, tanpa POI published, atau bila ada POI tanpa foto / di luar BBox.
- Hanya **satu** rilis `aktif`; rollback menandai versi lebih baru `ditarik`.
- Setiap aksi tulis & login dicatat ke `audit_log` (nilai lama & baru, IP, waktu).

## Peta sebaran POI

Halaman `/peta` memakai **peta OpenStreetMap asli** — sumber ubin, latar, warna titik, dan label
disamakan dengan peta di aplikasi Android ARAHIN:

- Ubin raster `https://tile.openstreetmap.org/{z}/{x}/{y}.png` (perlu internet), latar `#E9EDE6`.
- Titik POI: cincin krem + warna status — `#3F6B4F` published, `#C69A55` draft/duplikat <100 m,
  `#B86F52` di luar BBox.
- Label nama bergaya krem, kartu info saat kursor diarahkan, klik titik → membuka POI terkait.
- Kotak **BBOX offline** bergaris putus-putus (108.90–109.75 E; -7.75–-7.15 S).
- Tombol: tampilkan semua titik, sembunyikan/tampilkan batas BBOX, sembunyikan/tampilkan label.

Pustaka peta (Leaflet 1.9.4) disimpan di `public/vendor/leaflet/` dan skrip peta di `public/js/peta.js`,
jadi halaman jalan tanpa CDN dan tanpa langkah build. Aset sumbernya bisa diperbarui lewat
`npm install leaflet` lalu menyalin `node_modules/leaflet/dist/` ke folder tersebut.

## Struktur penting

```
app/
  Http/Controllers/   Dashboard, Poi, PoiFoto, Kategori, Rilis, AreaOffline,
                      Kalibrasi, UsulanPoi, LaporanRute, AdminUser, AuditLog,
                      Pengaturan, Auth
  Models/             Poi, Kategori, PoiFoto, Rilis, AreaOffline, Pengaturan,
                      OverrideEdge, UsulanPoi, LaporanRute, AuditLog, Trayek, User
  Services/AuditService.php     Pencatat audit log
  Support/Peran.php             Peta hak akses (RBAC)
  Support/Geo.php               BBox & haversine
database/
  migrations/2026_11_26_000002_create_arahin_tables.php   Skema §5
  seeders/ArahinSeeder.php                                Data demo Purwokerto–Banyumas
resources/views/
  layouts/arahin.blade.php      Shell + CSS desain (dari mockup)
  partials/poi-drawer.blade.php Editor POI + pratinjau kartu aplikasi
  partials/release-modal.blade.php, partials/audit-table.blade.php
  arahin/*.blade.php            Ringkasan, poi, peta, kategori, rilis, offline,
                                kalibrasi, moderasi, laporan, admin, audit, pengaturan
  auth/login.blade.php, auth/register.blade.php
routes/web.php                  Semua route dasbor
```

## Catatan cakupan

Sudah berjalan: seluruh 12 layar di atas dengan aksi tulis nyata ke SQLite.
Peta sebaran (`/peta`) sudah memakai pustaka peta sungguhan (Leaflet + ubin OpenStreetMap) dengan
gaya yang sama seperti aplikasi Android.
Belum diimplementasikan (pengembangan lanjutan per dokumen): pembentukan artefak
`mapdata.db`/`.pmtiles` sungguhan (unduhan masih berupa JSON deskriptif) dan endpoint REST `/api/*` (§8).