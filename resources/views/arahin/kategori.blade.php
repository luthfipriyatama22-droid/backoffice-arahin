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
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                    <span style="padding:4px 10px; border-radius:8px; background:{{ $warna }}1A; color:{{ $warna }}; font-size:11px; font-weight:700; text-transform:uppercase;">Grup: {{ $kat->grup }}</span>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="tabular" style="font-size:12px; font-weight:600; color:#737A73;">Urutan #{{ $kat->urutan }}</span>
                        <button type="button" class="icon-btn" title="Sunting kategori (nama, grup, warna, urutan, OSM tag)"
                                onclick="openKategoriDrawer({{ $kat->id }})">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </button>
                    </div>
                </div>
                <h3 style="font-size:18px; font-weight:700; margin:12px 0 4px 0; display:flex; align-items:center; gap:8px;">
                    <span style="width:12px; height:12px; border-radius:4px; background:{{ $warna }}; border:1px solid rgba(32,36,32,0.15); display:inline-block;"></span>
                    {{ $kat->nama }}
                </h3>
                <div style="font-size:12px; color:#737A73; font-family:monospace;">{{ $kat->osm_tag ?: '-' }}</div>
                <div class="tabular" style="margin-top:10px; font-size:12.5px; font-weight:600; color:#3F6B4F;">Digunakan oleh {{ $used }} POI aktif</div>
            </div>

            <div style="display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid #EFECE4;">
                <form method="POST" action="{{ route('kategori.toggle', $kat) }}">
                    @csrf
                    <button type="submit" style="padding:5px 11px; border-radius:999px; font-size:11.5px; font-weight:700; background:{{ $kat->aktif ? '#E5EBDD' : '#F5F4EE' }}; color:{{ $kat->aktif ? '#3F6B4F' : '#737A73' }};">
                        {{ $kat->aktif ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </form>

                @if ($used > 0)
                    {{-- Kategori masih dipakai POI: POI dipindahkan dulu, lalu kategori dihapus. --}}
                    <button type="button" class="icon-btn icon-btn-danger" title="Hapus kategori (POI dipindahkan lebih dulu)"
                            onclick="openKategoriPindah({{ $kat->id }}, @js($kat->nama), {{ $used }})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </button>
                @else
                    <form method="POST" action="{{ route('kategori.destroy', $kat) }}"
                          data-konfirmasi="Kategori {{ $kat->nama }} akan dihapus dari database. Tindakan ini tidak bisa dibatalkan."
                          data-konfirmasi-judul="Hapus kategori?"
                          data-konfirmasi-tombol="Ya, hapus kategori">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus kategori">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Panel geser untuk menyunting kategori (dibuka dari ikon pensil) --}}
<div id="kategoriDrawerBackdrop" class="overlay-backdrop">
    <div class="drawer-panel arahin-glass-sheet">
        <form id="kategoriEditorForm" method="POST" action="" style="display:flex; flex-direction:column; justify-content:space-between; height:100%; gap:18px;">
            @csrf
            @method('PUT')

            <div class="drawer-body" style="display:flex; flex-direction:column; gap:16px;">
                <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
                    <div>
                        <span style="font-size:11px; font-weight:700; color:#3F6B4F; text-transform:uppercase;">Editor Kategori POI</span>
                        <h2 id="kategoriDrawerTitle" style="font-size:20px; font-weight:700; margin:2px 0 0 0;">Sunting Kategori</h2>
                    </div>
                    <button type="button" onclick="closeKategoriDrawer()" class="arahin-sub" style="width:36px; height:36px; flex:0 0 auto; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div>
                    <label class="field-label">Nama Kategori *</label>
                    <input id="katNama" class="field-input" type="text" name="nama" required placeholder="Contoh: Rumah Makan" />
                </div>

                <div class="split-even">
                    <div>
                        <label class="field-label">Grup Perjalanan *</label>
                        <select id="katGrup" class="field-input" name="grup">
                            @foreach (['tujuan', 'singgah', 'mobilitas'] as $g)
                                <option value="{{ $g }}">{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Nama Ikon (dipakai peta) *</label>
                        <input id="katIkon" class="field-input" type="text" name="ikon" required placeholder="restaurant" />
                    </div>
                </div>

                <div>
                    <label class="field-label">Warna Kategori</label>
                    <div class="warna-picker" data-warna-picker>
                        <div class="warna-baris">
                            <input type="color" class="warna-swatch" value="{{ $warnaAwal }}" aria-label="Geser untuk memilih warna" />
                            <input id="katWarna" class="field-input warna-hex" name="warna" maxlength="7" placeholder="#C69A55"
                                   pattern="^#[0-9A-Fa-f]{6}$" title="Kode hex 6 digit, mis. #C69A55" />
                        </div>
                        <div class="warna-presets" aria-label="Palet warna cepat">
                            @foreach ($palet as $w)
                                <button type="button" class="warna-dot" data-warna="{{ $w }}" style="background:{{ $w }}" title="{{ $w }}" aria-label="Pakai warna {{ $w }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="split-even">
                    <div>
                        <label class="field-label">Urutan Tampil *</label>
                        <input id="katUrutan" class="field-input tabular" type="number" name="urutan" min="0" required />
                    </div>
                    <div>
                        <label class="field-label">OSM Tag (opsional)</label>
                        <input id="katOsm" class="field-input" type="text" name="osm_tag" placeholder="amenity=restaurant" />
                    </div>
                </div>
            </div>

            <div class="drawer-footer" style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeKategoriDrawer()" class="btn-secondary" style="min-width:120px; height:42px; font-size:13px;">Batal</button>
                <button type="submit" class="btn-primary" style="min-width:170px; height:42px; font-size:13px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@php
    $dataKategori = $kategori->mapWithKeys(fn ($k) => [$k->id => [
        'nama'    => $k->nama,
        'grup'    => $k->grup,
        'ikon'    => $k->ikon,
        'warna'   => $k->warna,
        'urutan'  => $k->urutan,
        'osm_tag' => $k->osm_tag,
    ]]);
@endphp
<script>
    // Nama variabel dibedakan dari window.KATEGORI_DATA milik drawer POI (array),
    // supaya keduanya tidak saling menimpa.
    window.KATEGORI_EDITOR_DATA = @json($dataKategori);

    function openKategoriDrawer(id) {
        const data = (window.KATEGORI_EDITOR_DATA || {})[id];
        const backdrop = document.getElementById('kategoriDrawerBackdrop');
        if (!data || !backdrop) return;

        document.getElementById('kategoriEditorForm').action = '/kategori/' + id;
        document.getElementById('kategoriDrawerTitle').textContent = 'Sunting: ' + data.nama;
        document.getElementById('katNama').value = data.nama || '';
        document.getElementById('katGrup').value = data.grup || 'tujuan';
        document.getElementById('katIkon').value = data.ikon || '';
        document.getElementById('katUrutan').value = data.urutan ?? 0;
        document.getElementById('katOsm').value = data.osm_tag || '';

        const picker = document.querySelector('#kategoriDrawerBackdrop [data-warna-picker]');
        const hex = document.getElementById('katWarna');
        const swatch = picker ? picker.querySelector('.warna-swatch') : null;
        const nilai = data.warna || '{{ $warnaAwal }}';

        hex.value = nilai.toUpperCase();
        if (swatch) swatch.value = nilai.toLowerCase();
        if (picker) {
            picker.querySelectorAll('.warna-dot').forEach(function (d) {
                d.classList.toggle('aktif', (d.dataset.warna || '').toUpperCase() === nilai.toUpperCase());
            });
        }

        backdrop.classList.add('open');
    }

    function closeKategoriDrawer() {
        document.getElementById('kategoriDrawerBackdrop')?.classList.remove('open');
    }

    document.getElementById('kategoriDrawerBackdrop')?.addEventListener('click', function (e) {
        if (e.target === this) closeKategoriDrawer();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeKategoriDrawer();
    });
</script>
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
