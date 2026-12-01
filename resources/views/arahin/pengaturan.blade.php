@extends('layouts.arahin')

@section('content')
<div class="split-even">
    <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:14px;">
        <h2 style="font-size:17px; font-weight:700; margin:0;">Trayek &amp; Halte Angkutan Umum (Smart Transport)</h2>

        @foreach ($trayek as $tr)
            <div class="arahin-sub" style="padding:14px; border-radius:15px;">
                <div style="display:flex; justify-content:space-between; font-size:12px; font-weight:700; color:#3F6B4F;">
                    <span>{{ $tr->moda }}</span>
                    <span class="tabular">{{ $tr->tarif }} · {{ $tr->jadwal }}</span>
                </div>
                <div style="font-size:15px; font-weight:700; margin-top:4px;">{{ $tr->nama }}</div>
                <div style="font-size:12.5px; color:#737A73; margin-top:4px;">{{ $tr->rute }}</div>
            </div>
        @endforeach

        <details>
            <summary style="cursor:pointer; font-size:12px; font-weight:700; color:#3F6B4F;">Tambah trayek</summary>
            <form method="POST" action="{{ route('trayek.store') }}" style="display:flex; flex-direction:column; gap:8px; margin-top:10px;">
                @csrf
                <input class="field-input" name="nama" required placeholder="Nama trayek" />
                <input class="field-input" name="moda" placeholder="Moda (mis. Bus Rapid Transit)" />
                <input class="field-input" name="rute" placeholder="Rute" />
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <input class="field-input" name="tarif" placeholder="Tarif" />
                    <input class="field-input" name="jadwal" placeholder="Jadwal" />
                </div>
                <button type="submit" class="btn-secondary" style="height:36px; font-size:12px;">Simpan Trayek</button>
            </form>
        </details>
    </div>

    <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:16px;">
        <h2 style="font-size:17px; font-weight:700; margin:0;">Pengaturan Aplikasi Pengguna</h2>

        <form method="POST" action="{{ route('pengaturan.app') }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div>
                <label class="field-label">Versi Minimum Aplikasi</label>
                <input class="field-input tabular" type="text" name="versi_minimum" value="{{ $pengaturan['versi_minimum'] }}" />
            </div>
            <div>
                <label class="field-label">Pengumuman Dalam Aplikasi</label>
                <textarea class="field-textarea" name="pengumuman" rows="3">{{ $pengaturan['pengumuman'] }}</textarea>
            </div>
            <button type="submit" class="btn-secondary" style="height:38px; font-size:12.5px;">Simpan Pengaturan</button>
        </form>

        <form method="POST" action="{{ route('pengaturan.ai') }}" class="arahin-sub" style="padding:12px 14px; border-radius:14px; display:flex; align-items:center; justify-content:space-between;">
            @csrf
            <div>
                <div style="font-size:14px; font-weight:600;">Saklar Fitur AI Mobility Planner</div>
                <div style="font-size:12px; color:#737A73;">Aktifkan perencana perjalanan multi-stop di aplikasi</div>
            </div>
            <button type="submit" style="width:46px; height:26px; border-radius:999px; padding:3px; background:{{ $pengaturan['ai_planner_aktif'] ? '#3F6B4F' : '#D8CBB5' }};">
                <div style="width:20px; height:20px; border-radius:50%; background:#FAFAF7; transform:translateX({{ $pengaturan['ai_planner_aktif'] ? '20px' : '0px' }}); transition:transform 0.2s;"></div>
            </button>
        </form>
    </div>
</div>
@endsection
