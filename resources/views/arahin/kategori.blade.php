@extends('layouts.arahin')

@php
    // Palet cepat: warna merek ARAHIN + beberapa warna pendukung yang mudah dibedakan.
    $palet = ['#3F6B4F', '#294936', '#B86F52', '#C69A55', '#6B8E7F', '#8C682B', '#4A6FA5', '#A05A8B', '#5C6B73', '#202420'];
    $warnaAwal = '#C69A55';
@endphp

@section('content')
<div class="arahin-card" style="padding:20px; border-radius:22px;">
    <h2 style="font-size:17px; font-weight:700; margin:0 0 12px 0;">Tambah Kategori Baru</h2>
    <form method="POST" action="{{ route('kategori.store') }}" style="display:grid; grid-template-columns:1.3fr 0.9fr 0.9fr 1.6fr 0.7fr; gap:12px; align-items:start;">
        @csrf
        <div>
            <label class="field-label">Nama</label>
            <input class="field-input" name="nama" required placeholder="Contoh: Toko Roti" value="{{ old('nama') }}" />
        </div>
        <div>
            <label class="field-label">Grup</label>
            <select class="field-input" name="grup">
                <option value="tujuan">tujuan</option>
                <option value="singgah" selected>singgah</option>
                <option value="mobilitas">mobilitas</option>
            </select>
        </div>
        <div>
                    <label class="field-label">Ikon</label>
                    <input class="field-input" name="ikon" required placeholder="bakery" value="{{ old('ikon') }}" />
                </div>
                <div>
                    <label class="field-label">Warna Kategori</label>
                    <div class="warna-picker" data-warna-picker>
                        <div class="warna-baris">
                            <input type="color" class="warna-swatch" value="{{ old('warna', $warnaAwal) }}" aria-label="Geser untuk memilih warna" />
                            <input class="field-input warna-hex" name="warna" maxlength="7" placeholder="#C69A55"
                                   value="{{ old('warna', $warnaAwal) }}" pattern="^#[0-9A-Fa-f]{6}$" title="Kode hex 6 digit, mis. #C69A55" />
                        </div>
                        <div class="warna-presets" aria-label="Palet warna cepat">
                            @foreach ($palet as $w)
                                <button type="button" class="warna-dot {{ strtoupper(old('warna', $warnaAwal)) === $w ? 'aktif' : '' }}"
                                        data-warna="{{ $w }}" style="background:{{ $w }}" title="{{ $w }}" aria-label="Pakai warna {{ $w }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div>
                    <label class="field-label">Urutan</label>
                    <input class="field-input tabular" type="number" name="urutan" value="{{ old('urutan', 5) }}" min="0" />
                </div>
        <div style="grid-column:1 / -1;">
            <label class="field-label">Tag OSM (opsional)</label>
            <input class="field-input" name="osm_tag" placeholder="shop=bakery|pastry" value="{{ old('osm_tag') }}" />
        </div>
        <div style="grid-column:1 / -1;">
            <button type="submit" class="btn-primary" style="height:42px; padding:0 18px; font-size:13px;">Simpan Kategori</button>
        </div>
    </form>
</div>

<div class="cards-grid">
    @foreach ($kategori as $kat)
        @php
            $used = $kat->jumlahPoiAktif();
            $warna = $kat->warna ?: '#737A73';
        @endphp
        <div class="arahin-card" style="padding:20px; border-radius:22px; display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
            <div>
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <span style="padding:4px 10px; border-radius:8px; background:{{ $warna }}1A; color:{{ $warna }}; font-size:11px; font-weight:700; text-transform:uppercase;">Grup: {{ $kat->grup }}</span>
                    <span class="tabular" style="font-size:12px; font-weight:600; color:#737A73;">Urutan #{{ $kat->urutan }}</span>
                </div>
                <h3 style="font-size:18px; font-weight:700; margin:12px 0 4px 0; display:flex; align-items:center; gap:8px;">
                    <span style="width:12px; height:12px; border-radius:4px; background:{{ $warna }}; border:1px solid rgba(32,36,32,0.15); display:inline-block;"></span>
                    {{ $kat->nama }}
                </h3>
                <div style="font-size:12px; color:#737A73; font-family:monospace;">{{ $kat->osm_tag ?: '-' }}</div>
                <div class="tabular" style="margin-top:10px; font-size:12.5px; font-weight:600; color:#3F6B4F;">Digunakan oleh {{ $used }} POI aktif</div>
            </div>

            <details>
                <summary style="cursor:pointer; font-size:12px; font-weight:700; color:#3F6B4F;">Ubah kategori</summary>
                <form method="POST" action="{{ route('kategori.update', $kat) }}" style="display:flex; flex-direction:column; gap:8px; margin-top:10px;">
                    @csrf
                    @method('PUT')
                    <input class="field-input" name="nama" value="{{ $kat->nama }}" required />
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                        <select class="field-input" name="grup">
                            @foreach (['tujuan', 'singgah', 'mobilitas'] as $g)
                                <option value="{{ $g }}" @selected($kat->grup === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                        <input class="field-input" name="ikon" value="{{ $kat->ikon }}" required />
                    </div>
                    <div class="warna-picker" data-warna-picker>
                                            <div class="warna-baris">
                                                <input type="color" class="warna-swatch" value="{{ $kat->warna ?: $warnaAwal }}" aria-label="Geser untuk memilih warna" />
                                                <input class="field-input warna-hex" name="warna" maxlength="7" placeholder="#C69A55"
                                                       value="{{ $kat->warna }}" pattern="^#[0-9A-Fa-f]{6}$" title="Kode hex 6 digit, mis. #C69A55" />
                                            </div>
                                            <div class="warna-presets" aria-label="Palet warna cepat">
                                                @foreach ($palet as $w)
                                                    <button type="button" class="warna-dot {{ strtoupper((string) $kat->warna) === $w ? 'aktif' : '' }}"
                                                            data-warna="{{ $w }}" style="background:{{ $w }}" title="{{ $w }}" aria-label="Pakai warna {{ $w }}"></button>
                                                @endforeach
                                            </div>
                                        </div>
                                        <input class="field-input tabular" type="number" name="urutan" value="{{ $kat->urutan }}" min="0" />
                    <input class="field-input" name="osm_tag" value="{{ $kat->osm_tag }}" placeholder="OSM tag" />
                    <button type="submit" class="btn-secondary" style="height:36px; font-size:12px;">Simpan Perubahan</button>
                </form>
            </details>

            <div style="display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid #EFECE4;">
                <form method="POST" action="{{ route('kategori.toggle', $kat) }}">
                    @csrf
                    <button type="submit" style="padding:5px 11px; border-radius:999px; font-size:11.5px; font-weight:700; background:{{ $kat->aktif ? '#E5EBDD' : '#F5F4EE' }}; color:{{ $kat->aktif ? '#3F6B4F' : '#737A73' }};">
                        {{ $kat->aktif ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('kategori.destroy', $kat) }}" onsubmit="return confirm(@js($used > 0
                    ? 'Kategori ' . $kat->nama . ' tidak bisa dihapus karena masih dipakai ' . $used . ' POI.'
                    : 'Hapus kategori ' . $kat->nama . '?'))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger" title="Hapus kategori" style="height:32px; padding:0 12px; font-size:12px; border-radius:10px;">Hapus</button>
                                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    // Sinkronkan pemilih warna: kotak palet native (geser) <-> kode hex <-> palet cepat.
    (function () {
        function normalisasi(hex) {
            if (!hex) return null;
            let v = String(hex).trim();
            if (v.charAt(0) !== '#') v = '#' + v;
            if (/^#[0-9a-fA-F]{3}$/.test(v)) {
                v = '#' + v[1] + v[1] + v[2] + v[2] + v[3] + v[3];
            }
            return /^#[0-9a-fA-F]{6}$/.test(v) ? v.toUpperCase() : null;
        }

        document.querySelectorAll('[data-warna-picker]').forEach(function (picker) {
            const swatch = picker.querySelector('.warna-swatch');
            const hex = picker.querySelector('.warna-hex');
            const dots = picker.querySelectorAll('.warna-dot');
            if (!swatch || !hex) return;

            const tandaiDot = function (nilai) {
                const target = (nilai || '').toUpperCase();
                dots.forEach(function (d) {
                    d.classList.toggle('aktif', d.dataset.warna.toUpperCase() === target);
                });
            };

            swatch.addEventListener('input', function () {
                hex.value = swatch.value.toUpperCase();
                tandaiDot(hex.value);
            });

            hex.addEventListener('input', function () {
                const n = normalisasi(hex.value);
                if (n) {
                    swatch.value = n.toLowerCase();
                    tandaiDot(n);
                }
            });

            hex.addEventListener('blur', function () {
                const n = normalisasi(hex.value);
                if (n) hex.value = n;
            });

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    const w = dot.dataset.warna;
                    swatch.value = w.toLowerCase();
                    hex.value = w.toUpperCase();
                    tandaiDot(w);
                });
            });
        });
    })();
</script>
@endpush
