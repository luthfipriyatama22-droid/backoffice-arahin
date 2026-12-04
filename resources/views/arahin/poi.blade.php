@extends('layouts.arahin')

@section('content')
@php
    $poiData = $pois->mapWithKeys(function ($p) {
        return [$p->id => [
            'id'           => $p->id,
            'nama'         => $p->nama,
            'kategori_id'  => $p->kategori_id,
            'deskripsi'    => $p->deskripsi,
            'lat'          => $p->lat,
            'lon'          => $p->lon,
            'jam_buka'     => $p->jam_buka,
            'rentang_harga'=> $p->rentang_harga,
            'fasilitas'    => $p->fasilitas ?? [],
            'status'       => $p->status,
            'ada_foto'     => $p->fotos->isNotEmpty(),
                        'nama_foto'    => $p->fotos->first()->berkas ?? null,
                        'atribusi_foto' => $p->fotos->first()->atribusi ?? null,
                        'foto_url'     => $p->fotoUtamaUrl(),
        ]];
    });
@endphp

<form method="GET" action="{{ route('poi.index') }}" class="arahin-glass" style="padding:14px 18px; border-radius:20px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
        <input type="text" name="cari" value="{{ $filter['cari'] }}" placeholder="Cari nama POI, deskripsi, atau osm_id..." class="field-input" style="width:250px; height:36px; font-size:13px;" />

        <select name="kategori" onchange="this.form.submit()" class="field-input" style="width:auto; height:36px; font-size:12.5px; font-weight:600;">
            <option value="">Semua Kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected((int) $filter['kategori'] === $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>

        <select name="status" onchange="this.form.submit()" class="field-input" style="width:auto; height:36px; font-size:12.5px; font-weight:600;">
            <option value="">Semua Status</option>
            @foreach (['published', 'draft', 'merged', 'rejected'] as $s)
                <option value="{{ $s }}" @selected($filter['status'] === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-secondary" style="height:36px; padding:0 12px; font-size:12.5px;">Terapkan</button>
    </div>

    <label style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:600; color:#737A73; cursor:pointer;">
        <input type="checkbox" name="tampil_hapus" value="1" onchange="this.form.submit()" @checked($filter['tampilHapus']) style="accent-color:#3F6B4F;" />
        <span>Tampilkan POI terhapus {{ $jumlahTerhapus > 0 ? '(' . $jumlahTerhapus . ' baris masih ada di database)' : '(tidak ada)' }}</span>
    </label>
</form>

<div class="table-wrap arahin-card">
    <table class="arahin-table">
        <thead>
            <tr>
                <th>Nama POI &amp; Sumber</th>
                <th>Kategori</th>
                <th>Koordinat &amp; BBox</th>
                <th>Foto Asli</th>
                <th>Status</th>
                <th class="aksi-col">Aksi CRUD</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pois as $poi)
                @php
                    $kat = $poi->kategori;
                    $inside = $poi->dalamBbox();
                    $dup = $poi->duplikatTerdekat();
                    $isDeleted = (bool) $poi->dihapus_pada;
                @endphp
                <tr style="{{ $isDeleted ? 'opacity:0.55; background:#F5F4EE;' : '' }}">
                    <td>
                        <div style="font-weight:700; color:#202420;">{{ $poi->nama }}</div>
                        <div class="tabular" style="font-size:11.5px; color:#737A73; margin-top:2px;">
                            Sumber: {{ $poi->sumber }} {{ $poi->osm_id ? '· ' . $poi->osm_id : '' }} · {{ number_format($poi->jarakKm(), 1, ',', '.') }} km ({{ $poi->waktuMenit() }} mnt)
                        </div>
                        @if ($dup && ! $isDeleted && $poi->status !== 'merged')
                            <div style="margin-top:4px; display:inline-flex; align-items:center; gap:5px; padding:2px 8px; border-radius:6px; background:rgba(198,154,85,0.18); color:#8C682B; font-size:11px; font-weight:600;">
                                Peringatan duplikat: {{ $dup['meters'] }} m dari "{{ $dup['poi']->nama }}"
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="padding:4px 10px; border-radius:8px; background:{{ $kat?->warna ?? '#737A73' }}1A; color:{{ $kat?->warna ?? '#737A73' }}; font-size:12px; font-weight:600;">
                            {{ $kat?->nama ?? 'Tanpa Kategori' }}
                        </span>
                    </td>
                    <td class="tabular">
                        <div style="font-size:12.5px; font-weight:600;">{{ number_format($poi->lat, 4, '.', '') }}, {{ number_format($poi->lon, 4, '.', '') }}</div>
                        <div style="font-size:11px; font-weight:600; color:{{ $inside ? '#3F6B4F' : '#B86F52' }}; margin-top:2px;">
                            {{ $inside ? 'Di dalam BBox Banyumas' : 'Di luar BBox!' }}
                        </div>
                    </td>
                    <td class="tabular">
                                            @php $fotoUrl = $poi->fotoUtamaUrl(); @endphp
                                            <div style="display:flex; align-items:center; gap:8px;">
                                                @if ($fotoUrl)
                                                    <img src="{{ $fotoUrl }}" alt="Foto {{ $poi->nama }}" class="foto-mini" loading="lazy" />
                                                @endif
                                                <span style="padding:3px 8px; border-radius:7px; background:{{ $poi->fotos->isNotEmpty() ? '#E5EBDD' : 'rgba(184,111,82,0.15)' }}; color:{{ $poi->fotos->isNotEmpty() ? '#3F6B4F' : '#B86F52' }}; font-size:11.5px; font-weight:600; white-space:nowrap;">
                                                    {{ $poi->fotos->count() }} foto asli
                                                </span>
                                            </div>
                                        </td>
                    <td>
                        <span style="padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; background:{{ $isDeleted ? 'rgba(184,111,82,0.16)' : ($poi->status === 'published' ? '#E5EBDD' : ($poi->status === 'merged' ? '#D8CBB5' : '#F5F4EE')) }}; color:{{ $isDeleted ? '#B86F52' : ($poi->status === 'published' ? '#3F6B4F' : '#202420') }};">
                            {{ $isDeleted ? 'TERHAPUS (soft)' : $poi->status }}
                        </span>
                        @if ($isDeleted)
                            <div class="tabular" style="font-size:10.5px; color:#737A73; margin-top:3px;">{{ $poi->dihapus_pada?->format('d M Y · H:i') }}</div>
                        @endif
                    </td>
                    <td class="aksi-col">
                                            <div class="aksi-group">
                                                @if ($isDeleted)
                                                    <form method="POST" action="{{ route('poi.pulihkan', $poi) }}">
                                                        @csrf
                                                        <button type="submit" class="btn-secondary btn-mini" title="Kembalikan POI ke daftar aktif">
                                                            Pulihkan
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('poi.permanen', $poi) }}"
                                                          data-konfirmasi="POI {{ $poi->nama }} akan dibuang permanen dari database beserta fotonya. Baris ini tidak bisa dikembalikan."
                                                          data-konfirmasi-judul="Hapus permanen dari database?"
                                                          data-konfirmasi-tombol="Ya, hapus permanen">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus permanen dari database">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    @if ($poi->status === 'draft')
                                                        <form method="POST" action="{{ route('poi.publish', $poi) }}">
                                                            @csrf
                                                            <button type="submit" class="btn-primary btn-mini">Publikasikan</button>
                                                        </form>
                                                    @endif

                                                    @if ($dup && $poi->status !== 'merged')
                                                        <button type="button" class="btn-secondary btn-mini"
                                                            onclick="openMergeModal({{ $poi->id }}, {{ $dup['poi']->id }}, @js($poi->nama), @js($dup['poi']->nama))">Gabung</button>
                                                    @endif

                                                    <button type="button" class="icon-btn" title="Sunting POI & Pratinjau Kartu"
                                                        onclick="openPoiDrawer({{ $poi->id }})">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                                    </button>

                                                    <form method="POST" action="{{ route('poi.destroy', $poi) }}"
                                                          data-konfirmasi="POI {{ $poi->nama }} akan dihapus dari database beserta fotonya. Tindakan ini tidak bisa dibatalkan."
                                                          data-konfirmasi-judul="Hapus POI dari database?"
                                                          data-konfirmasi-tombol="Ya, hapus POI">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus POI dari database (permanen)">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#737A73;">Tidak ada POI yang cocok dengan filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>


@endsection

@push('scripts')
    <script>
        window.POI_DATA = @json($poiData);
    </script>
@endpush