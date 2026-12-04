@extends('layouts.arahin')

@section('content')
<div class="split-even">
    <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:16px;">
        <div>
            <h2 style="font-size:17px; font-weight:700; margin:0;">Profil Kecepatan per Kelas Jalan</h2>
            <p style="font-size:12px; color:#737A73; margin:2px 0 0 0;">Validasi wajib: kecepatan &gt; 0 km/jam agar ETA tidak nol atau tak terhingga.</p>
        </div>

        <div class="tabular" style="display:flex; flex-direction:column; gap:10px;">
            @foreach ($profil as $sp)
                            <form method="POST" action="{{ route('kalibrasi.kecepatan', $sp['kelas_jalan']) }}" class="arahin-sub" style="padding:10px 14px; border-radius:14px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
                                @csrf
                                <div style="min-width:0;">
                                    <div style="font-size:13px; font-weight:700; text-transform:uppercase; color:#3F6B4F;">{{ $sp['kelas_jalan'] }}</div>
                                    <div style="font-size:12px; color:#737A73;">{{ $sp['label'] }}</div>
                                </div>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <input type="number" min="1" max="120" value="{{ (int) $sp['km_per_jam'] }}" name="km_per_jam" onchange="this.form.submit()" class="field-input tabular" style="width:74px; height:36px; text-align:right; font-weight:700;" />
                                    <span style="font-size:12px; font-weight:600; color:#737A73;">km/j</span>
                                </div>
                            </form>
                        @endforeach
        </div>

        <div class="arahin-glass" style="padding:14px; border-radius:16px;">
            <div style="font-size:12px; font-weight:700; color:#3F6B4F; margin-bottom:6px;">UJI SIMULASI RUTE A → B (PURWOKERTO–BATURRADEN)</div>
            <div class="tabular" style="display:flex; align-items:center; justify-content:space-between; font-size:13.5px; gap:10px;">
                <span><strong>{{ $uji['asal']['nama'] }}</strong> → <strong>{{ $uji['tujuan']['nama'] }}</strong></span>
                <span style="padding:4px 10px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-weight:700; white-space:nowrap;">{{ number_format($uji['jarak'], 1, ',', '.') }} km · Est. {{ $uji['menit'] }} menit</span>
            </div>
        </div>

        <div class="arahin-sub" style="padding:12px; border-radius:14px;">
            <div style="font-size:12px; font-weight:700; color:#737A73; margin-bottom:8px;">Pengaturan Mesin Rute</div>
            <form method="POST" action="{{ route('kalibrasi.rute') }}" style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:8px; align-items:end;">
                @csrf
                <div>
                    <label class="field-label">Batas detour (menit)</label>
                    <input class="field-input tabular" type="number" step="1" name="batas_detour_menit" value="{{ $rute['batas_detour_menit'] ?? 10 }}" />
                </div>
                <div>
                    <label class="field-label">Penalti belok (detik)</label>
                    <input class="field-input tabular" type="number" step="1" name="penalti_belok_detik" value="{{ $rute['penalti_belok_detik'] ?? 18 }}" />
                </div>
                <div>
                    <label class="field-label">Pengali jam sibuk</label>
                    <input class="field-input tabular" type="number" step="0.05" name="pengali_jam_sibuk" value="{{ $rute['pengali_jam_sibuk'] ?? 1.25 }}" />
                </div>
                <button type="submit" class="btn-secondary" style="height:42px; padding:0 12px; font-size:12px;">Simpan</button>
            </form>
        </div>
    </div>

    <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; gap:14px;">
        <div>
            <h2 style="font-size:17px; font-weight:700; margin:0;">Override Graf Jalan (Tambalan Darurat)</h2>
            <p style="font-size:12px; color:#737A73; margin:2px 0 0 0;">Geometri jalan milik OSM; dasbor menyimpan larangan moda, tutup jalan, &amp; paksa arah.</p>
        </div>

        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach ($override as $ov)
                <div class="arahin-sub" style="padding:13px 14px; border-radius:15px; display:flex; flex-direction:column; gap:6px;">
                    <div style="display:flex; align-items:center; justify-content:space-between;">
                        <span style="padding:3px 9px; border-radius:7px; background:rgba(184,111,82,0.16); color:#B86F52; font-size:11px; font-weight:700; text-transform:uppercase;">{{ str_replace('_', ' ', $ov->tipe) }} · Moda: {{ $ov->moda }}</span>
                        <form method="POST" action="{{ route('kalibrasi.override.destroy', $ov) }}" data-konfirmasi="Override pada segmen ini akan dihapus dan rute kembali memakai bobot bawaan OSM." data-konfirmasi-judul="Hapus override graf?" data-konfirmasi-tombol="Ya, hapus override">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="height:26px; padding:0 9px; font-size:11px; border-radius:8px;">Hapus</button>
                        </form>
                    </div>
                    <div style="font-size:14px; font-weight:700;">{{ $ov->segmen }}</div>
                    <div style="font-size:12.5px; color:#737A73;">{{ $ov->alasan }}</div>
                    <div class="tabular" style="font-size:11px; color:#3F6B4F; font-weight:600;">Berlaku: {{ $ov->berlaku }}</div>
                </div>
            @endforeach
        </div>

        <details>
            <summary style="cursor:pointer; font-size:12px; font-weight:700; color:#3F6B4F;">Tambah override graf</summary>
            <form method="POST" action="{{ route('kalibrasi.override.store') }}" style="display:flex; flex-direction:column; gap:8px; margin-top:10px;">
                @csrf
                <input class="field-input" name="segmen" required placeholder="Nama segmen jalan" />
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <input class="field-input tabular" name="lat1" required placeholder="lat1" value="-7.4241" />
                    <input class="field-input tabular" name="lon1" required placeholder="lon1" value="109.2312" />
                    <input class="field-input tabular" name="lat2" required placeholder="lat2" value="-7.4248" />
                    <input class="field-input tabular" name="lon2" required placeholder="lon2" value="109.2320" />
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <select class="field-input" name="tipe">
                        <option value="tutup">tutup</option>
                        <option value="larang_moda">larang_moda</option>
                        <option value="paksa_arah">paksa_arah</option>
                    </select>
                    <select class="field-input" name="moda">
                        <option value="mobil">mobil</option>
                        <option value="motor">motor</option>
                        <option value="kaki">kaki</option>
                        <option value="semua">semua</option>
                    </select>
                </div>
                <input class="field-input" name="alasan" placeholder="Alasan" />
                <input class="field-input" name="berlaku" placeholder="Berlaku (mis. Permanen)" />
                <button type="submit" class="btn-secondary" style="height:36px; font-size:12px;">Simpan Override</button>
            </form>
        </details>
    </div>
</div>
@endsection
