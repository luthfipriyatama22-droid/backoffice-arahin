@extends('layouts.arahin')

@section('content')
@php
    $roleLabel = auth()->user()->labelPeran();
    $totalAreaMb = $areaOffline->sum('ukuran_byte') / 1048576;
@endphp

@if ($aktifRilis)
    @php $aktifVersi = $aktifRilis->versi; @endphp
@else
    @php $aktifVersi = 0; @endphp
@endif

<div class="arahin-glass" style="padding:12px 18px; border-radius:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
    <div style="display:flex; align-items:center; gap:10px; font-size:13px;">
        <span style="padding:3px 9px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-weight:700; font-size:11px;">PERAN AKTIF: {{ strtoupper($roleLabel) }}</span>
        <span style="color:#737A73;">Pemisahan hak akses aktif: Editor menyunting draf POI; Operator Rilis menerbitkan versi <strong style="color:#202420;">vN</strong>.</span>
    </div>
    <span class="tabular" style="font-size:12px; font-weight:600; color:#3F6B4F;">BBox Banyumas: 108.90°E – 109.75°E</span>
</div>

<section class="kpi-grid">
    <div class="arahin-card" style="padding:18px; border-radius:20px;">
        <div style="font-size:12px; font-weight:600; color:#737A73;">POI Terkurasi (Purwokerto–Banyumas)</div>
        <div class="tabular" style="display:flex; align-items:baseline; justify-content:space-between; margin-top:10px;">
            <span style="font-size:28px; font-weight:700;">{{ $totalPoi }}</span>
            <span style="font-size:12px; font-weight:600; color:#3F6B4F;">{{ $published }} published · {{ $draft }} draft</span>
        </div>
    </div>

    <div class="arahin-glass-forest" style="padding:18px; border-radius:20px;">
        <div style="font-size:12px; font-weight:600; color:#E5EBDD;">Rilis Dataset Aktif</div>
        <div class="tabular" style="display:flex; align-items:baseline; justify-content:space-between; margin-top:10px;">
            <span style="font-size:28px; font-weight:700;">{{ $aktifRilis ? 'v' . $aktifVersi : '—' }}</span>
            <span style="font-size:12px; color:#E5EBDD;">{{ $aktifRilis ? number_format($aktifRilis->ukuran_byte / 1048576, 1, ',', '.') . ' MB · Offline' : 'Belum ada' }}</span>
        </div>
    </div>

    <div class="arahin-card" style="padding:18px; border-radius:20px;">
        <div style="font-size:12px; font-weight:600; color:#737A73;">Laporan Rute Salah Terbuka</div>
        <div class="tabular" style="display:flex; align-items:baseline; justify-content:space-between; margin-top:10px;">
            <span style="font-size:28px; font-weight:700; color:#B86F52;">{{ $laporanTerbuka }}</span>
            <a href="{{ route('laporan.index') }}" style="font-size:12px; font-weight:600; color:#3F6B4F;">Tindak lanjuti →</a>
        </div>
    </div>

    <div class="arahin-card" style="padding:18px; border-radius:20px;">
        <div style="font-size:12px; font-weight:600; color:#737A73;">Wilayah Peta Offline (.pmtiles)</div>
        <div class="tabular" style="display:flex; align-items:baseline; justify-content:space-between; margin-top:10px;">
            <span style="font-size:28px; font-weight:700;">{{ $areaOffline->count() }}</span>
            <span style="font-size:12px; font-weight:600; color:#3F6B4F;">z0–15 · {{ number_format($totalAreaMb, 1, ',', '.') }} MB total</span>
        </div>
    </div>
</section>

<section class="split-2">
    <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:14px;">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <div>
                <h2 style="font-size:17px; font-weight:700; margin:0;">Sebaran POI per Kategori Resmi</h2>
                <p style="font-size:12px; color:#737A73; margin:2px 0 0 0;">Kurasi lapangan menggantikan data OSM yang tipis (5 toko roti, 72 kafe)</p>
            </div>
            <a href="{{ route('poi.index') }}" class="btn-secondary" style="height:34px; padding:0 12px; font-size:12px; display:inline-flex; align-items:center;">Kelola POI</a>
        </div>

        <div class="tabular" style="display:flex; flex-direction:column; gap:12px;">
            @foreach ($kategori as $kat)
                @php
                    $count = $poiPerKategori[$kat->id] ?? 0;
                    $pct = $totalPoi ? round($count / $totalPoi * 100) : 0;
                @endphp
                <div>
                    <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:600; margin-bottom:5px;">
                        <span>{{ $kat->nama }} <span style="font-weight:400; color:#737A73;">({{ $kat->grup }})</span></span>
                        <span style="color:#737A73;">{{ $count }} titik ({{ $pct }}%)</span>
                    </div>
                    <div style="height:8px; border-radius:999px; background:#F5F4EE; overflow:hidden;">
                        <div style="width:{{ $pct }}%; height:100%; background:{{ $kat->warna }}; border-radius:999px;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="arahin-glass" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
        <div>
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="padding:3px 9px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:11px; font-weight:700;">STAGING &amp; RILIS vN</span>
                <span class="tabular" style="font-size:12px; color:#737A73;">{{ $aktifRilis && $aktifRilis->diaktifkan_pada ? $aktifRilis->diaktifkan_pada->format('d M Y · H:i') : '—' }}</span>
            </div>
            <h2 style="font-size:18px; font-weight:700; margin:10px 0 4px 0;">{{ $aktifRilis ? 'Rilis Dataset v' . $aktifVersi : 'Belum ada rilis aktif' }}</h2>
            <p style="font-size:13px; color:#737A73; margin:0; line-height:1.5;">{{ $aktifRilis->changelog ?? 'Buat rilis pertama dari POI yang sudah dipublikasikan.' }}</p>
        </div>

        <div class="arahin-sub tabular" style="padding:12px; border-radius:14px; font-size:12px; display:flex; flex-direction:column; gap:4px;">
            <div style="display:flex; justify-content:space-between;"><span style="color:#737A73;">Artefak DB:</span><strong>mapdata.db ({{ $aktifRilis->hash_mapdata ?? '—' }})</strong></div>
            <div style="display:flex; justify-content:space-between;"><span style="color:#737A73;">POI Draf Siap Rilis:</span><strong style="color:#3F6B4F;">{{ $draft }} POI menunggu rilis v{{ $aktifVersi + 1 }}</strong></div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('rilis.index') }}" class="btn-primary" style="flex:1; height:40px; font-size:13px; display:inline-flex; align-items:center; justify-content:center;">Buka Manajemen Rilis</a>
            <a href="{{ route('audit.index') }}" class="btn-secondary" style="height:40px; padding:0 14px; font-size:13px; display:inline-flex; align-items:center;">Audit Log</a>
        </div>
    </div>
</section>

<section class="arahin-card" style="padding:20px; border-radius:22px;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
        <h2 style="font-size:16px; font-weight:700; margin:0;">Aktivitas Audit Terbaru (Immutable)</h2>
        <a href="{{ route('audit.index') }}" style="font-size:12px; font-weight:600; color:#3F6B4F;">Lihat semua jejak →</a>
    </div>
    @include('partials.audit-table', ['log' => $auditTerbaru])
</section>
@endsection
