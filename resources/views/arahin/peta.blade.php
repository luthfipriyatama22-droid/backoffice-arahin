@extends('layouts.arahin')

@section('content')
@php
    $aktif = collect($pois)->map(fn ($x) => $x['poi']);

    // Proyeksi koordinat ke area SVG (mengikuti mockup HTML).
    $x = fn ($lon) => (int) min(820, max(80, round((($lon - 109.15) / 0.16) * 620 + 140)));
    $y = fn ($lat) => (int) min(365, max(70, round(((-7.29 - $lat) / 0.16) * 280 + 75)));
@endphp

<div class="arahin-glass" style="padding:20px; border-radius:24px; display:flex; flex-direction:column; gap:16px;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
        <div>
            <h2 style="font-size:18px; font-weight:700; margin:0;">Peta Sebaran POI &amp; Validasi Batas BBox Banyumas</h2>
            <p style="font-size:13px; color:#737A73; margin:2px 0 0 0;">Memeriksa seluruh titik terhadap batas offline (108.90°E–109.75°E, -7.75°S–-7.15°S) dan klaster radius &lt;100 m.</p>
        </div>
        <div style="display:flex; gap:10px; font-size:12px; font-weight:600;">
            <span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:50%; background:#3F6B4F;"></span> Published</span>
            <span style="display:inline-flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:50%; background:#C69A55;"></span> Draft / Duplikat &lt;100m</span>
        </div>
    </div>

    <div style="position:relative; height:420px; border-radius:20px; background:#F5F4EE; border:1px solid #D8CBB5; overflow:hidden;">
        <svg style="width:100%; height:100%;" viewBox="0 0 900 420" fill="none">
            <rect x="44" y="28" width="812" height="364" rx="18" stroke="#3F6B4F" stroke-width="1.8" stroke-dasharray="6 5" fill="rgba(229,235,221,0.16)"/>
            <text x="60" y="48" fill="#3F6B4F" font-size="11" font-weight="700">BBOX OFFLINE: BANYUMAS + PURWOKERTO (z0–15)</text>

            <path d="M 120 310 L 760 285" stroke="#FAFAF7" stroke-width="12"/>
            <path d="M 430 40 L 455 385" stroke="#FAFAF7" stroke-width="12"/>
            <path d="M 442 296 C 440 215, 436 140, 434 86" stroke="#3F6B4F" stroke-width="4"/>

            @foreach ($pois as $item)
                @php
                    $p = $item['poi'];
                    $warna = $item['dup'] ? '#C69A55' : ($item['dalam'] ? '#3F6B4F' : '#B86F52');
                    $cx = $x($p->lon);
                    $cy = $y($p->lat);
                @endphp
                <a href="{{ route('poi.index', ['cari' => $p->nama]) }}">
                    <g style="cursor:pointer;">
                        <circle cx="{{ $cx }}" cy="{{ $cy }}" r="8" fill="{{ $warna }}" stroke="#FAFAF7" stroke-width="2.5"/>
                        <rect x="{{ $cx + 12 }}" y="{{ $cy - 11 }}" width="{{ min(185, mb_strlen($p->nama) * 7 + 16) }}" height="22" rx="7" fill="#FAFAF7" stroke="#D8CBB5"/>
                        <text x="{{ $cx + 20 }}" y="{{ $cy + 4 }}" fill="#202420" font-size="11" font-weight="600">{{ \Illuminate\Support\Str::limit($p->nama, 22) }}</text>
                    </g>
                </a>
            @endforeach
        </svg>
    </div>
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
@endsection
