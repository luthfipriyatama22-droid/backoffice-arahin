@extends('layouts.arahin')

@section('content')
<div class="arahin-glass" style="padding:18px 20px; border-radius:22px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
    <div>
        <div style="font-size:11px; font-weight:700; color:#3F6B4F; text-transform:uppercase; letter-spacing:0.05em;">Pemeriksaan Otomatis Pra-Rilis (CRUD ARAHIN §6.4)</div>
        <div class="tabular" style="margin-top:6px; display:flex; flex-wrap:wrap; gap:14px; font-size:13px;">
            <span style="color:{{ $jumlahTerbit > 0 ? '#3F6B4F' : '#B86F52' }}; font-weight:600;">✔ Jumlah POI Published: {{ $jumlahTerbit }}</span>
            <span style="color:{{ $tanpaFoto->isEmpty() ? '#3F6B4F' : '#B86F52' }}; font-weight:600;">{{ $tanpaFoto->isEmpty() ? '✔' : '✘' }} Validasi Foto Asli: {{ $tanpaFoto->count() }} tanpa foto</span>
            <span style="color:{{ $luarBbox->isEmpty() ? '#3F6B4F' : '#B86F52' }}; font-weight:600;">{{ $luarBbox->isEmpty() ? '✔' : '✘' }} Validasi BBox Banyumas: {{ $luarBbox->count() }} di luar batas</span>
        </div>
    </div>

    @if (auth()->user()->boleh('publishRilis'))
        <button type="button" class="btn-primary" style="height:42px; padding:0 18px; font-size:13px;" onclick="openReleaseModal()" @disabled(! $lolos)>
            Buat &amp; Terbitkan Rilis v{{ (int) ($rilis->first()->versi ?? 0) + 1 }}
        </button>
    @endif
</div>

<div style="display:flex; flex-direction:column; gap:14px;">
    @forelse ($rilis as $rel)
        @php $isAktif = $rel->status === 'aktif'; @endphp
        <div class="{{ $isAktif ? 'arahin-glass-forest' : 'arahin-card' }}" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:14px;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="tabular" style="font-size:20px; font-weight:700;">Rilis Dataset v{{ $rel->versi }}</span>
                    <span style="padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; text-transform:uppercase; background:{{ $isAktif ? '#FAFAF7' : '#F5F4EE' }}; color:{{ $isAktif ? '#294936' : '#737A73' }};">{{ $rel->status }}</span>
                </div>

                <div style="display:flex; align-items:center; gap:8px;">
                    @if (! $isAktif && auth()->user()->boleh('rollbackRilis'))
                        <form method="POST" action="{{ route('rilis.rollback', $rel) }}" data-konfirmasi="Rollback ke rilis v{{ $rel->versi }}? Rilis yang sedang aktif akan digantikan versi ini." data-konfirmasi-judul="Rollback rilis dataset?" data-konfirmasi-tombol="Ya, rollback">
                            @csrf
                            <button type="submit" style="height:36px; padding:0 14px; border-radius:11px; background:#FAFAF7; color:#294936; border:1px solid #D8CBB5; font-size:12.5px; font-weight:600;">Rollback ke v{{ $rel->versi }}</button>
                        </form>
                    @endif
                    <a href="{{ route('rilis.unduh', $rel) }}" style="height:36px; padding:0 14px; border-radius:11px; background:{{ $isAktif ? 'rgba(250,250,247,0.18)' : '#F5F4EE' }}; color:{{ $isAktif ? '#FAFAF7' : '#202420' }}; font-size:12.5px; font-weight:600; display:inline-flex; align-items:center;">Unduh mapdata.db</a>
                </div>
            </div>

            <p style="margin:0; font-size:14px; color:{{ $isAktif ? '#E5EBDD' : '#202420' }}; line-height:1.5;"><strong>Changelog:</strong> {{ $rel->changelog }}</p>

            <div class="tabular" style="display:flex; flex-wrap:wrap; gap:16px; font-size:12px; color:{{ $isAktif ? 'rgba(229,235,221,0.88)' : '#737A73' }};">
                <span>POI Published: <strong>{{ $rel->jumlah_poi }}</strong></span>
                <span>Area Offline: <strong>{{ $rel->jumlah_area }}</strong></span>
                <span>Ukuran DB: <strong>{{ number_format($rel->ukuran_byte / 1048576, 1, ',', '.') }} MB</strong></span>
                <span>Hash: <code>{{ $rel->hash_mapdata }}</code></span>
                <span>Oleh: {{ $rel->dibuat_oleh }} ({{ optional($rel->dibuat_pada)->format('d M Y · H:i') }})</span>
            </div>

            <div style="padding-top:10px; border-top:1px solid {{ $isAktif ? 'rgba(250,250,247,0.18)' : '#EFECE4' }}; display:flex; flex-wrap:wrap; gap:8px;">
                            @foreach ($rel->area() as $ar)
                                <span style="padding:4px 10px; border-radius:8px; background:{{ $isAktif ? 'rgba(250,250,247,0.14)' : '#F5F4EE' }}; font-size:11.5px;">
                                    <strong>[AREA]</strong> {{ $ar->nama }} · {{ $ar->ukuran_label }}
                                </span>
                            @endforeach
                        </div>
        </div>
    @empty
        <div class="arahin-card" style="padding:24px; border-radius:22px; text-align:center; color:#737A73;">Belum ada rilis dataset.</div>
    @endforelse
</div>
@endsection
