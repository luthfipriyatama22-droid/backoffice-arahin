@extends('layouts.arahin')

@section('content')
@php
    // Data titik untuk peta: koordinat, warna status, hasil cek batas & duplikat.
    $titik = collect($pois)->map(function ($item) {
        $p = $item['poi'];

        return [
            'nama'     => $p->nama,
            'lat'      => (float) $p->lat,
            'lon'      => (float) $p->lon,
            'status'   => $p->status,
            'kategori' => $p->kategori?->nama ?? 'Tanpa Kategori',
            'warna'    => $item['dup'] ? '#C69A55' : ($item['dalam'] ? '#3F6B4F' : '#B86F52'),
            'dalam'    => (bool) $item['dalam'],
            'dup'      => $item['dup'] ? [
                'nama'   => $item['dup']['poi']->nama,
                'meters' => $item['dup']['meters'],
            ] : null,
            'url'      => route('poi.index', ['cari' => $p->nama]),
        ];
    })->values();

    $jumlahDalam = collect($pois)->where('dalam', true)->count();
    $jumlahDup   = collect($pois)->whereNotNull('dup')->count();
@endphp

<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">

<div class="arahin-glass" style="padding:20px; border-radius:24px; display:flex; flex-direction:column; gap:16px;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
        <div>
            <h2 style="font-size:18px; font-weight:700; margin:0;">Peta Sebaran POI &amp; Validasi Batas BBox Banyumas</h2>
            <p style="font-size:13px; color:#737A73; margin:2px 0 0 0;">
                Peta OpenStreetMap yang sama dengan aplikasi ARAHIN. Setiap titik diperiksa terhadap batas offline
                (108.90°E–109.75°E, -7.75°S–-7.15°S) dan klaster radius &lt;100 m.
            </p>
        </div>
        <div style="display:flex; gap:10px; font-size:12px; font-weight:600; flex-wrap:wrap;">
            <span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:50%; background:#3F6B4F;"></span> Published</span>
            <span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:50%; background:#C69A55;"></span> Draft / Duplikat &lt;100m</span>
            <span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:50%; background:#B86F52;"></span> Di luar BBox</span>
        </div>
    </div>

    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <button type="button" id="peta-fit" class="btn-secondary" style="padding:8px 14px; font-size:12px;">Tampilkan semua titik</button>
        <button type="button" id="peta-bbox" class="btn-secondary" style="padding:8px 14px; font-size:12px;" aria-pressed="true">Batas BBOX: tampil</button>
        <button type="button" id="peta-label" class="btn-secondary" style="padding:8px 14px; font-size:12px;" aria-pressed="true">Label nama: tampil</button>
        <span class="tabular" style="font-size:12px; color:#737A73;">
            {{ count($pois) }} titik · {{ $jumlahDalam }} di dalam BBox · {{ $jumlahDup }} duplikat &lt;100 m
        </span>
    </div>

    <div id="peta-arahim"
         style="position:relative; height:520px; border-radius:20px; background:#E9EDE6; border:1px solid #D8CBB5; overflow:hidden; z-index:0;"></div>

    <p style="font-size:11px; color:#737A73; margin:0;">
        Ubin peta dimuat dari tile.openstreetmap.org (butuh internet). Klik titik untuk membuka POI terkait.
    </p>
</div>

<div class="cards-grid">
    @foreach ($pois as $item)
        @php $p = $item['poi']; @endphp
        <div class="arahin-card" style="padding:16px; border-radius:20px;">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="padding:4px 10px; border-radius:8px; background:{{ $p->kategori?->warna ?? '#737A73' }}1A; color:{{ $p->kategori?->warna ?? '#737A73' }}; font-size:11px; font-weight:700;">{{ $p->kategori?->nama ?? 'Tanpa Kategori' }}</span>
                <span class="tabular" style="font-size:12px; font-weight:600; color:{{ $item['dalam'] ? '#3F6B4F' : '#B86F52' }};">{{ $item['dalam'] ? 'Di dalam BBox' : 'Di luar BBox' }}</span>
            </div>
            <div style="font-size:15px; font-weight:700; margin-top:10px;">{{ $p->nama }}</div>
            <div class="tabular" style="font-size:12px; color:#737A73; margin-top:3px;">{{ number_format($p->lat, 4, '.', '') }}, {{ number_format($p->lon, 4, '.', '') }}</div>
            @if ($item['dup'])
                <div style="margin-top:8px; padding:5px 9px; border-radius:8px; background:rgba(198,154,85,0.18); color:#8C682B; font-size:11px; font-weight:600;">
                    ⚠ {{ $item['dup']['meters'] }} m dari "{{ $item['dup']['poi']->nama }}"
                </div>
            @endif
        </div>
    @endforeach
</div>

<script type="application/json" id="peta-titik">@json($titik)</script>
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('js/peta.js') }}"></script>

<style>
    /* Titik, label, dan kontrol peta — mengikuti gaya aplikasi ARAHIN. */
    .titik-poi__dot {
        display: block; width: 18px; height: 18px; border-radius: 50%;
        border: 3px solid #FAFAF7;
        box-shadow: 0 2px 6px rgba(32, 36, 32, 0.28);
        cursor: pointer;
        transition: transform 0.12s ease;
    }
    .titik-poi:hover .titik-poi__dot { transform: scale(1.12); }

    .label-poi {
        padding: 2px 7px; border-radius: 7px;
        background: #FAFAF7; border: 1px solid #D8CBB5;
        color: #202420; font-size: 11px; font-weight: 600; line-height: 1.5;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(32, 36, 32, 0.08);
    }
    .label-poi::before { display: none; }

    .kartu-poi {
        padding: 8px 10px; border-radius: 12px;
        background: #FAFAF7; border: 1px solid #D8CBB5;
        box-shadow: 0 8px 20px rgba(32, 36, 32, 0.12);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        max-width: 260px; white-space: normal;
    }
    .kartu-poi::before { display: none; }

    .bbox-label {
        padding: 3px 8px; border-radius: 6px;
        background: rgba(250, 250, 247, 0.86);
        border: 1px dashed #3F6B4F;
        color: #3F6B4F; font-size: 11px; font-weight: 700;
        box-shadow: none;
    }
    .bbox-label::before { display: none; }

    .leaflet-control-zoom a {
        color: #3F6B4F !important;
        background: #FAFAF7 !important;
        border-color: #D8CBB5 !important;
        font-weight: 700;
    }
    .leaflet-control-zoom a:hover { background: #F5F4EE !important; }
    .leaflet-container { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    .leaflet-control-attribution {
        background: rgba(250, 250, 247, 0.86) !important;
        color: #737A73 !important; font-size: 10px !important;
    }
    .leaflet-control-scale-line {
        background: rgba(250, 250, 247, 0.86); border-color: #D8CBB5;
        color: #737A73; font-size: 10px;
    }
</style>
@endsection