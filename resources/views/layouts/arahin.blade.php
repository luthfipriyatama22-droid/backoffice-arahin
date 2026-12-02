@php
    use App\Models\AreaOffline;
    use App\Models\AuditLog;
    use App\Models\Kategori;
    use App\Models\LaporanRute;
    use App\Models\OverrideEdge;
    use App\Models\Poi;
    use App\Models\Rilis;
    use App\Models\UsulanPoi;
    use App\Support\Peran;

    $user = auth()->user();
    $r = request()->route()->getName();

    $jmlPoi = Poi::aktif()->where('status', '!=', 'merged')->count();
    $jmlKategori = Kategori::count();
    $jmlArea = AreaOffline::count();
    $jmlOverride = OverrideEdge::count();
    $jmlUsulan = UsulanPoi::where('status', 'baru')->count();
    $jmlLaporan = LaporanRute::whereIn('status', ['baru', 'diproses'])->count();
    $rilisAktif = Rilis::aktif();
    $jmlAudit = AuditLog::count();

    // Pemetaan judul & CTA per layar.
    $meta = [
        'dashboard'       => ['Ringkasan', 'Ringkasan Operasional & Rilis Dataset', 'Tambah POI Baru', 'poi'],
        'poi.index'       => ['Daftar POI (P0)', 'Kurasi Titik Lokasi (POI) Purwokerto & Banyumas', 'Tambah POI Baru', 'poi'],
        'peta'            => ['Peta Sebaran', 'Peta Sebaran POI, Batas BBox & Deteksi Duplikat', 'Tambah POI Baru', 'poi'],
        'kategori.index'  => ['Kategori POI (P0)', 'Daftar Kategori Resmi, Grup Mobilitas & Tag OSM', 'Tambah Kategori', 'kategori'],
        'rilis.index'     => ['Rilis Dataset vN (P0)', 'Staging, Validasi Otomatis, Publikasi & Rollback', 'Buat Draf Rilis Baru', 'rilis'],
        'offline.index'   => ['Area Offline (P1)', 'Manajemen Wilayah .pmtiles & Batas BBox', 'Tambah Area Offline', 'offline'],
        'kalibrasi.index' => ['Kalibrasi Rute & Override Graf (P1)', 'Profil Kecepatan Jalan, Uji Rute A→B & Override Segmen', 'Tambah Override Graf', 'override'],
        'moderasi.index'  => ['Moderasi Usulan POI (P1)', 'Antrean Usulan Lokasi dari Pengguna Aplikasi', 'Tinjau Antrean', 'none'],
        'laporan.index'   => ['Laporan Rute Salah (P1)', 'Laporan Navigasi Lapangan & Tindak Lanjut Graf', 'Tinjau Laporan', 'none'],
        'admin.index'     => ['Akun Admin (P1)', 'Manajemen Akun & Pemisahan Peran (RBAC)', 'Tambah Akun Admin', 'akun'],
        'audit.index'     => ['Audit Log (P1)', 'Rekam Jejak Perubahan Kronologis (Immutable)', 'Ekspor Audit CSV', 'ekspor'],
        'pengaturan.index'=> ['Trayek & Pengaturan App (P2)', 'Trayek Angkutan Umum, Pengumuman & Saklar Fitur', 'Tambah Trayek', 'trayek'],
    ];
    $m = $meta[$r] ?? $meta['dashboard'];

    $nav = [
        ['Lapisan Utama (P0)', [
            ['dashboard', 'Ringkasan', 'grid', null],
            ['poi.index', 'Daftar POI', 'pin', $jmlPoi],
            ['peta', 'Peta Sebaran', 'map', null],
            ['kategori.index', 'Kategori POI', 'tag', $jmlKategori],
            ['rilis.index', 'Rilis Dataset vN', 'package', 'v' . ($rilisAktif->versi ?? 0)],
        ]],
        ['Infrastruktur & Rute (P1)', [
            ['offline.index', 'Area Offline', 'offline', $jmlArea],
            ['kalibrasi.index', 'Kalibrasi & Override', 'route', $jmlOverride],
        ]],
        ['Moderasi & Audit (P1)', [
            ['moderasi.index', 'Usulan POI', 'inbox', $jmlUsulan],
            ['laporan.index', 'Laporan Rute', 'alert', $jmlLaporan],
            ['admin.index', 'Akun Admin', 'users', null],
            ['audit.index', 'Audit Log', 'clock', $jmlAudit],
        ]],
        ['Operasional (P2)', [
            ['pengaturan.index', 'Trayek & Pengaturan', 'sliders', null],
        ]],
    ];

    $ikon = [
        'grid' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>',
        'pin' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>',
        'map' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21 3 6"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>',
        'tag' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
        'package' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 9.4l-9-5.19"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
        'offline' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'route' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="19" r="2.5"/><circle cx="18" cy="5" r="2.5"/><path d="M8.5 19H12a3 3 0 0 0 3-3V8a3 3 0 0 1 3-3"/></svg>',
        'inbox' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>',
        'alert' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
        'users' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'clock' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>',
        'sliders' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>ARAHIN — Dasbor Admin CRUD & Manajemen Rilis Dataset</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --forest-green: #3F6B4F;
            --deep-forest: #294936;
            --warm-white: #FAFAF7;
            --soft-cream: #F5F4EE;
            --sage: #E5EBDD;
            --earth-beige: #D8CBB5;
            --terracotta: #B86F52;
            --golden-sand: #C69A55;
            --ink-1: #202420;
            --ink-2: #737A73;
            --glass-bg: rgba(255, 255, 255, 0.66);
            --glass-sheet: rgba(250, 250, 247, 0.90);
            --glass-border: rgba(255, 255, 255, 0.88);
            --card-border: rgba(216, 203, 181, 0.62);
            --divider: #EFECE4;
        }
        *, *::before, *::after { box-sizing: border-box; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; -webkit-font-smoothing: antialiased; }
        body {
            margin: 0; padding: 0; min-height: 100vh; color: var(--ink-1);
            background:
                radial-gradient(circle at 86% 6%, rgba(229, 235, 221, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 12% 36%, rgba(216, 203, 181, 0.36) 0%, transparent 50%),
                radial-gradient(circle at 75% 88%, rgba(229, 235, 221, 0.60) 0%, transparent 48%),
                #FAFAF7;
            overflow-x: hidden;
        }
        button { font-family: inherit; cursor: pointer; border: none; background: none; padding: 0; color: inherit; }
        button:disabled { opacity: 0.48; cursor: not-allowed; }
        input, select, textarea { font-family: inherit; color: var(--ink-1); }
        a { text-decoration: none; color: inherit; }
        .tabular { font-variant-numeric: tabular-nums; font-feature-settings: "tnum" 1, "cv05" 1; }

        .arahin-glass { background: var(--glass-bg); backdrop-filter: blur(24px) saturate(160%); -webkit-backdrop-filter: blur(24px) saturate(160%); border: 1px solid var(--glass-border); box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.94), 0 10px 28px -8px rgba(32, 36, 32, 0.06); }
        .arahin-glass-sheet { background: var(--glass-sheet); backdrop-filter: blur(32px) saturate(175%); -webkit-backdrop-filter: blur(32px) saturate(175%); border: 1px solid var(--glass-border); box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.96), 0 22px 48px -12px rgba(32, 36, 32, 0.14); }
        .arahin-glass-forest { background: linear-gradient(145deg, rgba(63, 107, 79, 0.92), rgba(41, 73, 54, 0.96)); backdrop-filter: blur(26px) saturate(165%); -webkit-backdrop-filter: blur(26px) saturate(165%); border: 1px solid rgba(229, 235, 221, 0.35); box-shadow: inset 0 1px 0 0 rgba(250, 250, 247, 0.35), 0 16px 32px -10px rgba(41, 73, 54, 0.34); color: #FAFAF7; }
        .arahin-card { background: #FAFAF7; border: 1px solid var(--card-border); box-shadow: 0 4px 16px -4px rgba(32, 36, 32, 0.04); }
        .arahin-sub { background: #F5F4EE; border: 1px solid rgba(216, 203, 181, 0.50); }

        .btn-primary { background: var(--forest-green); color: var(--warm-white); border-radius: 13px; font-weight: 600; box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.22), 0 6px 16px -4px rgba(63, 107, 79, 0.34); transition: background 0.15s ease, transform 0.12s ease; }
        .btn-primary:hover:not(:disabled) { background: var(--deep-forest); }
        .btn-primary:active:not(:disabled) { transform: scale(0.98); }
        .btn-secondary { background: #FAFAF7; color: var(--forest-green); border: 1px solid var(--earth-beige); border-radius: 13px; font-weight: 600; transition: background 0.15s ease, transform 0.12s ease; }
        .btn-secondary:hover:not(:disabled) { background: #F5F4EE; }
        .btn-danger { background: rgba(184, 111, 82, 0.12); color: var(--terracotta); border: 1px solid rgba(184, 111, 82, 0.32); border-radius: 13px; font-weight: 600; transition: background 0.15s ease; }
        .btn-danger:hover:not(:disabled) { background: rgba(184, 111, 82, 0.20); }

        .app-shell { display: flex; min-height: 100vh; width: 100%; }
        .sidebar { width: 280px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; padding: 18px 14px; display: flex; flex-direction: column; justify-content: space-between; border-right: 1px solid rgba(216, 203, 181, 0.55); z-index: 30; overflow-y: auto; }
        .main-area { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar { position: sticky; top: 0; z-index: 25; padding: 12px 24px; border-bottom: 1px solid rgba(216, 203, 181, 0.48); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .content-container { width: 100%; max-width: 1480px; margin: 0 auto; padding: 22px 24px 48px 24px; display: flex; flex-direction: column; gap: 20px; }

        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .split-2 { display: grid; grid-template-columns: 1.35fr 1fr; gap: 18px; }
        .split-even { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 16px; align-items: start; }

        .table-wrap { width: 100%; overflow-x: auto; border-radius: 20px; }
        table.arahin-table { width: 100%; border-collapse: collapse; text-align: left; min-width: 880px; }
        table.arahin-table th { padding: 12px 14px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-2); background: #F5F4EE; border-bottom: 1px solid var(--divider); white-space: nowrap; }
        table.arahin-table td { padding: 13px 14px; font-size: 13.5px; border-bottom: 1px solid var(--divider); vertical-align: middle; }
        table.arahin-table tbody tr:hover { background: rgba(229, 235, 221, 0.25); }

        .field-label { display: block; font-size: 12px; font-weight: 600; color: var(--ink-1); margin-bottom: 5px; }
        .field-input { width: 100%; height: 42px; padding: 0 13px; border-radius: 12px; background: #FAFAF7; border: 1px solid var(--earth-beige); font-size: 13.5px; outline: none; }
        .field-input:focus { border-color: var(--forest-green); box-shadow: 0 0 0 3px rgba(63, 107, 79, 0.12); }
        .field-textarea { width: 100%; padding: 10px 13px; border-radius: 12px; background: #FAFAF7; border: 1px solid var(--earth-beige); font-size: 13.5px; outline: none; resize: vertical; line-height: 1.5; min-height: 68px; max-height: 220px; overflow-y: auto; white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; }
        .field-textarea:focus { border-color: var(--forest-green); box-shadow: 0 0 0 3px rgba(63, 107, 79, 0.12); }
        /* Teks panjang tanpa spasi (mis. "wwww...") tidak boleh keluar dari kotak input */
        .field-input { overflow-wrap: anywhere; word-break: break-word; }

        /* ===== Pemilih warna kategori: palet + geser + kode hex ===== */
        .warna-picker { display: flex; flex-direction: column; gap: 7px; }
        .warna-baris { display: flex; align-items: center; gap: 8px; }
        .warna-swatch { flex: 0 0 auto; width: 42px; height: 42px; padding: 2px; border-radius: 12px; border: 1px solid var(--earth-beige); background: #FAFAF7; cursor: pointer; }
        .warna-swatch::-webkit-color-swatch-wrapper { padding: 0; }
        .warna-swatch::-webkit-color-swatch { border: none; border-radius: 9px; }
        .warna-hex { text-transform: uppercase; font-variant-numeric: tabular-nums; letter-spacing: 0.02em; }
        .warna-presets { display: flex; flex-wrap: wrap; gap: 6px; }
        .warna-dot { width: 22px; height: 22px; border-radius: 7px; border: 1px solid rgba(32, 36, 32, 0.14); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.5); transition: transform 0.12s ease, box-shadow 0.12s ease; }
        .warna-dot:hover { transform: translateY(-1px); }
        .warna-dot.aktif { box-shadow: 0 0 0 2px #FAFAF7, 0 0 0 4px var(--forest-green); }

        /* ===== Unggah foto POI ===== */
        .foto-drop { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 14px; background: #F5F4EE; border: 1px dashed var(--earth-beige); }
        .foto-preview { width: 68px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid var(--earth-beige); background: #FAFAF7; flex: 0 0 auto; }
        .foto-ikon { width: 46px; height: 46px; border-radius: 11px; background: #E5EBDD; color: #3F6B4F; display: flex; align-items: center; justify-content: center; flex: 0 0 auto; }
        .foto-meta { min-width: 0; flex: 1; }
        .foto-meta strong { display: block; font-size: 12.5px; font-weight: 700; color: #202420; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .foto-meta span { font-size: 11px; color: #737A73; }
        .foto-pilih { flex: 0 0 auto; height: 38px; padding: 0 14px; font-size: 12.5px; display: inline-flex; align-items: center; justify-content: center; }
        .foto-mini { width: 46px; height: 34px; object-fit: cover; border-radius: 7px; border: 1px solid var(--earth-beige); display: block; }

        .overlay-backdrop { position: fixed; inset: 0; z-index: 60; background: rgba(32, 36, 32, 0.24); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); display: flex; justify-content: flex-end; opacity: 0; pointer-events: none; transition: opacity 0.2s ease; }
        .overlay-backdrop.open { opacity: 1; pointer-events: auto; }
        .drawer-panel { width: 100%; max-width: 780px; height: 100%; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; border-radius: 28px 0 0 28px; transform: translateX(24px); transition: transform 0.22s ease; }
        /* Isi drawer yang bisa digulir; tombol aksi tetap di bawah tanpa latar putih */
        .drawer-body { flex: 1 1 auto; min-height: 0; overflow-y: auto; padding-right: 6px; }
        .overlay-backdrop.open .drawer-panel { transform: translateX(0); }
        .modal-backdrop { position: fixed; inset: 0; z-index: 70; background: rgba(32, 36, 32, 0.28); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity 0.18s ease; }
        .modal-backdrop.open { opacity: 1; pointer-events: auto; }
        .modal-card { width: 100%; max-width: 460px; border-radius: 26px; padding: 24px; }

        .hidden { display: none !important; }

        .flash-wrap { position: fixed; bottom: 24px; right: 24px; z-index: 90; display: flex; flex-direction: column; gap: 8px; }
        .flash { padding: 11px 18px; border-radius: 999px; font-size: 13px; font-weight: 500; box-shadow: 0 12px 28px rgba(32,36,32,0.22); display: flex; align-items: center; gap: 10px; max-width: 440px; }
        .flash-success { background: rgba(41,73,54,0.96); color: #FAFAF7; }
        .flash-error { background: rgba(184,111,82,0.96); color: #FAFAF7; }
        .flash-warning { background: rgba(198,154,85,0.98); color: #202420; }
        .flash-info { background: rgba(32,36,32,0.94); color: #FAFAF7; }

        /* Aksi tabel: tombol selalu satu baris, tidak turun / keluar kolom */
        table.arahin-table th.aksi-col, table.arahin-table td.aksi-col { width: 1%; white-space: nowrap; text-align: right; }
        .aksi-group { display: inline-flex; flex-wrap: nowrap; align-items: center; justify-content: flex-end; gap: 6px; }
        .aksi-group form { display: flex; margin: 0; }
        .btn-mini { height: 30px; padding: 0 10px; font-size: 11.5px; font-weight: 600; border-radius: 9px; white-space: nowrap; flex: 0 0 auto; display: inline-flex; align-items: center; gap: 5px; }
        .icon-btn { width: 30px; height: 30px; padding: 0; border-radius: 9px; flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(216, 203, 181, 0.55); background: #F5F4EE; color: #3F6B4F; }
        .icon-btn:hover { background: #E5EBDD; }
        .icon-btn-danger { background: rgba(184, 111, 82, 0.12); border-color: rgba(184, 111, 82, 0.32); color: #B86F52; }
        .icon-btn-danger:hover { background: rgba(184, 111, 82, 0.20); }

        /* Footer drawer: tanpa kotak/latar putih — tombol menempel langsung di panel */
        .drawer-footer { position: static; z-index: 5; background: transparent; backdrop-filter: none; -webkit-backdrop-filter: none; border-top: none !important; }

        /* Ringkasan pada <summary> tombol ubah kategori */
        summary.btn-summary { list-style: none; cursor: pointer; }
        summary.btn-summary::-webkit-details-marker { display: none; }

        /* Toolbar aksi pada tabel Akun Admin (susunan rapi: satu baris tombol + panel form) */
        .aksi-admin { display: inline-flex; flex-wrap: nowrap; align-items: flex-start; justify-content: flex-end; gap: 8px; }
        .aksi-admin form { margin: 0; }
        .aksi-btn {
            height: 30px; padding: 0 12px; border-radius: 9px;
            font-size: 11.5px; font-weight: 600; line-height: 1;
            display: inline-flex; align-items: center; justify-content: center;
            white-space: nowrap; cursor: pointer; border: 1px solid transparent;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .aksi-btn-netral { background: #F5F4EE; border-color: rgba(216, 203, 181, 0.75); color: #202420; }
        .aksi-btn-netral:hover { background: #EFECE4; }
        .aksi-btn-hijau { background: #E5EBDD; border-color: rgba(63, 107, 79, 0.28); color: #294936; }
        .aksi-btn-hijau:hover { background: #DCE7D1; }
        .aksi-btn-kuning { background: rgba(198, 154, 85, 0.16); border-color: rgba(198, 154, 85, 0.42); color: #8C682B; }
        .aksi-btn-kuning:hover { background: rgba(198, 154, 85, 0.26); }
        .aksi-menu { display: inline-block; }
        .aksi-menu > summary { list-style: none; }
        .aksi-menu > summary::-webkit-details-marker { display: none; }
        .aksi-panel {
            display: flex; gap: 6px; justify-content: flex-end; margin: 6px 0 0 auto; padding: 7px;
            width: max-content;
            border-radius: 12px; background: #FAFAF7; border: 1px solid rgba(216, 203, 181, 0.75);
            box-shadow: 0 12px 26px -14px rgba(32, 36, 32, 0.45);
        }
        .aksi-panel .field-input { height: 30px; width: 124px; font-size: 12px; }
        .aksi-panel .aksi-btn { height: 30px; }

        @media (max-width: 1180px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } .split-2, .split-even { grid-template-columns: 1fr; } }
        @media (max-width: 880px) {
            .sidebar { position: fixed; left: -300px; transition: left 0.22s ease; background: rgba(250, 250, 247, 0.97); }
            .sidebar.mobile-open { left: 0; }
            .mobile-menu-btn { display: inline-flex !important; }
            .topbar { padding: 12px 16px; }
            .content-container { padding: 16px 16px 40px 16px; }
        }
        @media (max-width: 560px) { .kpi-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="app-shell">
    {{-- SIDEBAR --}}
    <aside id="appSidebar" class="sidebar arahin-glass">
        <div style="display:flex; flex-direction:column; gap:18px;">
            <div style="padding:4px 8px; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="font-size:21px; font-weight:700; letter-spacing:-0.04em; color:#202420;">ARAHIN</span>
                    <span style="width:7px; height:7px; border-radius:50%; background:#3F6B4F;"></span>
                </div>
                <span style="padding:3px 8px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:10px; font-weight:700; letter-spacing:0.04em;">DASBOR</span>
            </div>

            <nav style="display:flex; flex-direction:column; gap:14px;">
                @foreach ($nav as [$judulGrup, $items])
                    <div>
                        <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#737A73; padding:0 10px; margin-bottom:4px;">{{ $judulGrup }}</div>
                        <div style="display:flex; flex-direction:column; gap:2px;">
                            @foreach ($items as [$namaRoute, $label, $namaIkon, $badge])
                                @php $aktif = $r === $namaRoute; @endphp
                                <a href="{{ route($namaRoute) }}"
                                   style="width:100%; height:38px; padding:0 10px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; background:{{ $aktif ? '#E5EBDD' : 'transparent' }}; color:{{ $aktif ? '#3F6B4F' : '#202420' }}; font-weight:{{ $aktif ? '600' : '500' }};">
                                    <span style="display:flex; align-items:center; gap:10px; font-size:13px;">
                                        <span style="color:{{ $aktif ? '#3F6B4F' : '#737A73' }}; display:flex;">{!! $ikon[$namaIkon] !!}</span>
                                        <span>{{ $label }}</span>
                                    </span>
                                    @if ($badge !== null)
                                        <span class="tabular" style="padding:1px 7px; border-radius:7px; font-size:11px; font-weight:700; background:{{ $aktif ? '#3F6B4F' : '#F5F4EE' }}; color:{{ $aktif ? '#FAFAF7' : '#737A73' }};">{{ $badge }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </div>

        <div style="display:flex; flex-direction:column; gap:10px; padding-top:14px;">
            <div class="arahin-sub" style="padding:11px 13px; border-radius:15px;">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <span style="font-size:10px; font-weight:700; color:#737A73; letter-spacing:0.04em;">ARSITEKTUR OFFLINE-FIRST</span>
                    <span style="width:7px; height:7px; border-radius:50%; background:#3F6B4F;"></span>
                </div>
                <div class="tabular" style="font-size:13px; font-weight:700; color:#202420; margin-top:3px;">mapdata.db + .pmtiles</div>
                <div style="font-size:11px; color:#737A73; margin-top:2px;">© OpenStreetMap contributors</div>
            </div>

            <div class="arahin-sub" style="padding:11px 13px; border-radius:15px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                    <div style="min-width:0;">
                        <div style="font-size:13px; font-weight:700; color:#202420; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->name }}</div>
                        <div style="font-size:11px; color:#737A73;">{{ $user->labelPeran() }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-danger" style="height:34px; padding:0 10px; font-size:11.5px; border-radius:10px;">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="main-area">
        <header class="topbar arahin-glass">
            <div style="display:flex; align-items:center; gap:12px;">
                <button type="button" onclick="document.getElementById('appSidebar').classList.toggle('mobile-open')" class="mobile-menu-btn arahin-sub" style="display:none; width:38px; height:38px; border-radius:12px; align-items:center; justify-content:center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="15" y2="17"/></svg>
                </button>
                <div>
                    <div style="display:flex; align-items:center; gap:6px; font-size:11px; font-weight:600; color:#737A73;">
                        <span>Lapisan ARAHIN · Purwokerto &amp; Banyumas</span>
                        <span>/</span>
                        <span style="color:#3F6B4F;">{{ $m[0] }}</span>
                    </div>
                    <h1 style="font-size:19px; font-weight:700; letter-spacing:-0.02em; margin:2px 0 0 0; color:#202420;">{{ $m[1] }}</h1>
                </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <a href="{{ route('rilis.index') }}" class="arahin-sub tabular" style="height:38px; padding:0 12px; border-radius:12px; display:inline-flex; align-items:center; gap:8px; font-size:12px; font-weight:600;">
                    <span style="width:8px; height:8px; border-radius:50%; background:#3F6B4F;"></span>
                    <span>{{ $rilisAktif ? 'Rilis v' . $rilisAktif->versi . ' Aktif' : 'Belum Ada Rilis Aktif' }}</span>
                </a>

                <div class="arahin-sub" style="height:38px; padding:0 12px; border-radius:12px; display:inline-flex; align-items:center; gap:8px; font-size:12px;">
                    <span style="color:#737A73; font-weight:500;">Peran:</span>
                    <strong style="color:#3F6B4F;">{{ $user->labelPeran() }}</strong>
                </div>

                @if ($m[3] !== 'none')
                    @php
                        $bolehCta = match ($m[3]) {
                            'poi', 'kategori' => $user->boleh('crudPoi') || $user->boleh('crudKategori'),
                            'rilis', 'offline', 'override', 'trayek' => $user->boleh('publishRilis') || $user->boleh('kalibrasiOverride'),
                            'akun' => $user->boleh('crudAdmin'),
                            'ekspor' => true,
                            default => true,
                        };
                    @endphp
                    <button type="button" class="btn-primary" style="height:38px; padding:0 15px; font-size:12.5px; display:inline-flex; align-items:center; gap:6px;"
                        @if (! $bolehCta) disabled @endif
                        onclick="arahinCta('{{ $m[3] }}')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <span>{{ $m[2] }}</span>
                    </button>
                @endif
            </div>
        </header>

        <main class="content-container">
            @if (session('success'))
                <div class="flash flash-success" data-flash>✔ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="flash flash-error" data-flash>✘ {{ session('error') }}</div>
            @endif
            @if (session('warning'))
                <div class="flash flash-warning" data-flash>⚠ {{ session('warning') }}</div>
            @endif
            @if ($errors->any())
                <div class="flash flash-error" data-flash>✘ {{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@include('partials.poi-drawer')
@include('partials.release-modal')
@include('partials.merge-modal')

<script>
    function arahinToast(pesan) {
        const el = document.createElement('div');
        el.className = 'flash flash-info';
        el.textContent = pesan;
        el.style.position = 'fixed';
        el.style.bottom = '24px';
        el.style.right = '24px';
        el.style.zIndex = '95';
        el.style.opacity = '0';
        el.style.transition = 'opacity .2s ease';
        document.body.appendChild(el);
        requestAnimationFrame(() => el.style.opacity = '1');
        setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 250); }, 2400);
    }

    // CTA kontekstual di topbar.
    function arahinCta(jenis) {
        if (jenis === 'poi') { openPoiDrawer(null); return; }
        if (jenis === 'rilis') { openReleaseModal(); return; }
        if (jenis === 'kategori') { window.location = @json(route('kategori.index')); return; }
        if (jenis === 'akun') {
            const formAdmin = document.getElementById('formTambahAdmin');
            if (formAdmin) {
                formAdmin.scrollIntoView({ behavior: 'smooth', block: 'center' });
                document.getElementById('inputNamaAdmin')?.focus();
                return;
            }
            window.location = @json(route('admin.index'));
            return;
        }
        if (jenis === 'ekspor') { window.location = @json(route('audit.ekspor')); return; }
        if (jenis === 'offline') { window.location = @json(route('offline.index')); return; }
        if (jenis === 'override') { window.location = @json(route('kalibrasi.index')); return; }
        if (jenis === 'trayek') { window.location = @json(route('pengaturan.index')); return; }
    }

    // ---- Drawer POI ----
    window.POI_DATA = window.POI_DATA || {};
    window.KATEGORI_DATA = window.KATEGORI_DATA || [];

    function openPoiDrawer(id) {
        const backdrop = document.getElementById('crudDrawerBackdrop');
        const form = document.getElementById('poiEditorForm');
        if (!backdrop || !form) { window.location = @json(route('poi.index')); return; }

        const p = id ? (window.POI_DATA[id] || null) : null;

        document.getElementById('drawerTitle').textContent = p ? ('Sunting: ' + p.nama) : 'Tambah POI Baru (Status Awal: Draft)';
        form.action = p ? ('/poi/' + p.id) : @json(route('poi.store'));
        document.getElementById('metodeOveride').value = p ? 'PUT' : '';

        form.nama.value = p ? p.nama : '';
        form.kategori_id.value = p ? p.kategori_id : (window.KATEGORI_DATA[0]?.id || '');
        form.status.value = p ? p.status : 'draft';
        form.lat.value = p ? p.lat : -7.4235;
        form.lon.value = p ? p.lon : 109.2360;
        form.jam_buka.value = p ? (p.jam_buka || '') : '08:00 – 22:00';
        form.rentang_harga.value = p ? (p.rentang_harga || 'sedang') : 'sedang';
        form.deskripsi.value = p ? (p.deskripsi || '') : '';
        const sisaKarakter = document.getElementById('sisaKarakter');
        if (sisaKarakter) sisaKarakter.textContent = Math.max(0, 300 - form.deskripsi.value.length);

        if (typeof window.setDrawerFotoInfo === 'function') {
            window.setDrawerFotoInfo(
                p ? (p.foto_url || null) : null,
                p ? (p.nama_foto || null) : null,
                p ? (p.atribusi_foto || null) : null
            );
        }

        // Fasilitas
        const dipilih = p && Array.isArray(p.fasilitas) ? p.fasilitas : ['wifi', 'parkir', 'toilet'];
        document.querySelectorAll('#poiEditorForm input[name="fasilitas[]"]').forEach(cb => { cb.checked = dipilih.includes(cb.value); });

        document.getElementById('previewPoiTitle').textContent = (p && p.nama) ? p.nama : 'Nama Destinasi / POI';
        document.getElementById('previewKatBadge').textContent = p ? (window.KATEGORI_DATA.find(k => String(k.id) === String(p.kategori_id))?.nama || 'Kategori') : 'Kategori';

        backdrop.classList.add('open');
    }

    function closeDrawer() { document.getElementById('crudDrawerBackdrop')?.classList.remove('open'); }

    // ---- Modal rilis ----
    function openReleaseModal() { document.getElementById('modalBackdrop')?.classList.add('open'); document.getElementById('releaseModalPanel')?.classList.remove('hidden'); document.getElementById('mergeModalPanel')?.classList.add('hidden'); }
    function openMergeModal(idSumber, idTujuan, namaSumber, namaTujuan) {
        const backdrop = document.getElementById('modalBackdrop');
        if (!backdrop) return;
        document.getElementById('releaseModalPanel')?.classList.add('hidden');
        document.getElementById('mergeModalPanel')?.classList.remove('hidden');
        document.getElementById('mergeSrcName').textContent = namaSumber;
        document.getElementById('mergeTgtName').textContent = namaTujuan;
        document.getElementById('mergeForm').action = '/poi/' + idSumber + '/gabung';
        document.getElementById('mergeTujuanId').value = idTujuan;
        backdrop.classList.add('open');
    }
    function closeModal() { document.getElementById('modalBackdrop')?.classList.remove('open'); }
    function closeAll() { closeDrawer(); closeModal(); }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('crudDrawerBackdrop')?.addEventListener('click', function (e) { if (e.target === this) closeDrawer(); });
        document.getElementById('modalBackdrop')?.addEventListener('click', function (e) { if (e.target === this) closeModal(); });

        document.querySelectorAll('[data-flash]').forEach(el => {
            setTimeout(() => { el.style.transition = 'opacity .4s ease'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 4200);
        });
    });
</script>
@stack('scripts')
</body>
</html>