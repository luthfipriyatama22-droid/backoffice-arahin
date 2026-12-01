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

## Akun demo (kata sandi: `password`)

Akun demo utama: **`raka@arahin.id`**. Tiga akun lain hanya untuk mendemokan RBAC.

| Surel | Peran |
|---|---|
| raka@arahin.id | superadmin |
| nadia@arahin.id | editor |
| dimas@arahin.id | verifikator |
| bagas@arahin.id | operator |

## Kesesuaian dengan ERD MK-1 (tugas MK-3)

Skema, fokus CRUD, dan bukti pemenuhan setiap ketentuan tugas dijelaskan pada
**[`docs/LAPORAN-TUGAS-MK3.md`](docs/LAPORAN-TUGAS-MK3.md)**.

Ringkas: tabel mengikuti ERD MK-1 (`admin_user`, `kategori`, `poi`, `poi_foto`,
`area_offline`, `rilis`, `pengaturan`, `override_edge`, `usulan_poi`, `laporan_rute`,
`audit_log`); fokus CRUD = **POI + KATEGORI**; data contoh 12 kategori & 14 POI.
Database: SQLite di `database/database.sqlite`.

## Modul dasbor (sesuai sidebar mockup)

| Layar | Route | Keterangan |
|---|---|---|
| Ringkasan | `/dashboard` | KPI, sebaran per kategori, rilis aktif, audit terbaru |
| Daftar POI | `/poi` | CRUD, publish, soft delete, gabung duplikat, drawer editor + pratinjau kartu |
| Peta Sebaran | `/peta` | Sebaran POI, validasi BBox, deteksi duplikat <100 m |
| Kategori POI | `/kategori` | CRUD, urutan, aktif/nonaktif, hapus hanya bila belum dipakai |
| Rilis Dataset vN | `/rilis` | Pemeriksaan pra-rilis, terbitkan, rollback, unduh artefak |
| Area Offline | `/area-offline` | Manajemen `.pmtiles`, potong ulang |
| Kalibrasi & Override | `/kalibrasi` | Profil kecepatan, pengaturan rute, uji rute A→B, override graf |
| Usulan POI | `/moderasi` | Setujui → POI draft / tolak |
| Laporan Rute | `/laporan` | Ubah status & tindakan, tutup laporan |
| Akun Admin | `/akun-admin` | Tambah akun, aktif/nonaktif, reset sandi |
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
- Hapus POI selalu **soft delete** (kolom `dihapus_pada`).
- Kategori hanya boleh dihapus bila belum dipakai POI.
- Rilis ditolak tanpa **changelog**, tanpa POI published, atau bila ada POI tanpa foto / di luar BBox.
- Hanya **satu** rilis `aktif`; rollback menandai versi lebih baru `ditarik`.
- Setiap aksi tulis & login dicatat ke `audit_log` (nilai lama & baru, IP, waktu).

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
Belum diimplementasikan (pengembangan lanjutan per dokumen): pembentukan artefak
`mapdata.db`/`.pmtiles` sungguhan (unduhan masih berupa JSON deskriptif), endpoint
REST `/api/*` (§8), serta integrasi peta interaktif berbasis pustaka peta (peta
sebaran & pin memakai SVG).