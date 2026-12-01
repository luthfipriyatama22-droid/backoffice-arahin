@extends('layouts.arahin')

@section('content')
<div class="arahin-sub" style="padding:14px 18px; border-radius:16px; font-size:12.5px; color:#202420;">
    <strong>Perintah Pemotongan Protomaps (.pmtiles):</strong>
    <code style="display:block; margin-top:6px; padding:10px 12px; border-radius:10px; background:#FAFAF7; border:1px solid #D8CBB5; font-family:monospace; font-size:12px; overflow-x:auto;">
        pmtiles extract https://build.protomaps.com/20261124.pmtiles banyumas_purwokerto_z0-15.pmtiles --bbox=108.90,-7.75,109.75,-7.15 --maxzoom=15
    </code>
</div>

<div class="cards-grid">
    @foreach ($area as $a)
        <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
            <div>
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <span style="padding:4px 10px; border-radius:8px; background:{{ $a->perlu_update ? 'rgba(184,111,82,0.15)' : '#E5EBDD' }}; color:{{ $a->perlu_update ? '#B86F52' : '#3F6B4F' }}; font-size:11px; font-weight:700;">
                        {{ $a->perlu_update ? 'Perlu Potong Ulang' : 'Mutakhir' }}
                    </span>
                    <span class="tabular" style="font-size:14px; font-weight:700;">{{ $a->ukuran_label }}</span>
                </div>
                <h3 style="font-size:17px; font-weight:700; margin:12px 0 4px 0;">{{ $a->nama }}</h3>
                <div style="font-size:12px; font-family:monospace; color:#737A73;">{{ $a->berkas }}</div>
                <div class="tabular" style="margin-top:10px; font-size:12px; color:#202420;">BBox: <code>{{ $a->bbox }}</code> · MaxZoom: <strong>z{{ $a->maxzoom }}</strong></div>
            </div>

            <div style="display:flex; gap:8px; padding-top:10px; border-top:1px solid #EFECE4;">
                <form method="POST" action="{{ route('offline.potong', $a) }}" style="flex:1;">
                    @csrf
                    <button type="submit" class="btn-primary" style="width:100%; height:36px; font-size:12px;">Potong Ulang (.pmtiles)</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<div class="arahin-card" style="padding:20px; border-radius:22px;">
    <h2 style="font-size:17px; font-weight:700; margin:0 0 12px 0;">Tambah Area Offline</h2>
    <form method="POST" action="{{ route('offline.store') }}" style="display:grid; grid-template-columns:1.4fr 1.2fr 1fr 1.2fr 1fr; gap:10px; align-items:end;">
        @csrf
        <div>
            <label class="field-label">Nama Area</label>
            <input class="field-input" name="nama" required placeholder="Purwokerto Kota (z0–15)" />
        </div>
        <div>
            <label class="field-label">BBox (west,south,east,north)</label>
            <input class="field-input" name="bbox" required placeholder="109.18,-7.47,109.29,-7.38" />
        </div>
        <div>
            <label class="field-label">MaxZoom</label>
            <input class="field-input tabular" type="number" name="maxzoom" value="15" min="1" max="20" />
        </div>
        <div>
            <label class="field-label">Berkas .pmtiles</label>
            <input class="field-input" name="berkas" required placeholder="purwokerto_kota_z0-15.pmtiles" />
        </div>
        <div>
            <label class="field-label">Ukuran</label>
            <input class="field-input" name="ukuran_label" placeholder="4,5 MB" />
        </div>
        <div style="grid-column:1 / -1;">
            <label class="field-label">URL Unduh (opsional)</label>
            <input class="field-input" name="url" placeholder="https://cdn.arahin.id/tiles/..." />
        </div>
        <div style="grid-column:1 / -1;">
            <button type="submit" class="btn-primary" style="height:42px; padding:0 18px; font-size:13px;">Simpan Area</button>
        </div>
    </form>
</div>
@endsection
