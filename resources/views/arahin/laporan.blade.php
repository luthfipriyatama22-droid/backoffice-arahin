@extends('layouts.arahin')

@section('content')
<div style="display:flex; flex-direction:column; gap:14px;">
    @forelse ($laporan as $lap)
        <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
            <div style="flex:1; min-width:280px;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="padding:4px 10px; border-radius:8px; background:rgba(184,111,82,0.16); color:#B86F52; font-size:11px; font-weight:700; text-transform:uppercase;">{{ str_replace('_', ' ', $lap->jenis) }}</span>
                    <span style="padding:4px 10px; border-radius:999px; background:{{ $lap->status === 'selesai' ? '#E5EBDD' : '#F5F4EE' }}; color:{{ $lap->status === 'selesai' ? '#3F6B4F' : '#202420' }}; font-size:11px; font-weight:700;">Status: {{ $lap->status }}</span>
                    <span class="tabular" style="font-size:12px; color:#737A73;">{{ optional($lap->dilaporkan_pada)->format('d M Y · H:i') }}</span>
                </div>
                <div class="tabular" style="font-size:14px; font-weight:700; margin-top:8px;">{{ $lap->titik_awal }} → {{ $lap->titik_tujuan }}</div>
                <p style="font-size:13px; color:#737A73; margin:4px 0 0 0;">{{ $lap->catatan }}</p>
            </div>

            <div style="min-width:260px;">
                @if ($lap->status !== 'selesai' && $lap->status !== 'diabaikan')
                    <form method="POST" action="{{ route('laporan.tindak', $lap) }}" style="display:flex; gap:8px; align-items:center;">
                        @csrf
                        <select class="field-input" name="status" style="height:38px; font-size:12.5px;">
                            @foreach (['diproses', 'selesai', 'diabaikan'] as $s)
                                <option value="{{ $s }}" @selected($lap->status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        <select class="field-input" name="tindakan" style="height:38px; font-size:12.5px;">
                            <option value="">— tindakan —</option>
                            @foreach (['override', 'perbaikan_poi', 'kirim_ke_osm'] as $t)
                                <option value="{{ $t }}" @selected($lap->tindakan === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-primary" style="height:38px; padding:0 14px; font-size:12.5px; white-space:nowrap;">Simpan</button>
                    </form>
                @else
                    <span style="font-size:12px; font-weight:600; color:#3F6B4F;">✔ Ditutup ({{ $lap->tindakan ?? 'tanpa tindakan' }})</span>
                @endif
            </div>
        </div>
    @empty
        <div class="arahin-card" style="padding:24px; border-radius:22px; text-align:center; color:#737A73;">Belum ada laporan rute.</div>
    @endforelse
</div>
@endsection
