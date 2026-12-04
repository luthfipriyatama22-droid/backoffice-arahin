@extends('layouts.arahin')

@section('content')
<div class="cards-grid" style="align-items:stretch;">
    @forelse ($usulan as $u)
        @php $kat = $u->kategori; @endphp
        <div class="arahin-card" style="height:100%; padding:20px; border-radius:22px; display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
            <div>
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <span style="padding:4px 10px; border-radius:8px; background:{{ $u->status === 'baru' ? 'rgba(198,154,85,0.2)' : '#E5EBDD' }}; color:{{ $u->status === 'baru' ? '#8C682B' : '#3F6B4F' }}; font-size:11px; font-weight:700; text-transform:uppercase;">Status: {{ $u->status }}</span>
                    <span style="font-size:12px; font-weight:600; color:#3F6B4F;">{{ $kat?->nama ?? '-' }}</span>
                </div>
                <h3 style="font-size:17px; font-weight:700; margin:10px 0 4px 0;">{{ $u->nama }}</h3>
                <div class="tabular" style="font-size:12px; color:#737A73;">Koordinat: {{ $u->lat }}, {{ $u->lon }} · Pengaju: {{ $u->pengaju }}</div>
                <p style="font-size:13px; color:#202420; margin:10px 0 0 0; line-height:1.5;">{{ $u->catatan }}</p>
            </div>

            @if ($u->status === 'baru')
                <div style="display:flex; gap:8px; padding-top:10px; border-top:1px solid #EFECE4;">
                    <form method="POST" action="{{ route('usulan.setujui', $u) }}" style="flex:1.4;">
                        @csrf
                        <button type="submit" class="btn-primary" style="width:100%; height:38px; font-size:12.5px;">Setujui → Jadi POI Draft</button>
                    </form>
                    <form method="POST" action="{{ route('usulan.tolak', $u) }}" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn-danger" style="width:100%; height:38px; font-size:12.5px;">Tolak</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="arahin-card" style="padding:24px; border-radius:22px; text-align:center; color:#737A73;">Belum ada usulan POI.</div>
    @endforelse
</div>
@endsection
