@php $kategoriList = \App\Models\Kategori::orderBy('urutan')->get(); @endphp

{{-- Slide-over Editor POI dengan pratinjau kartu aplikasi (CRUD ARAHIN §10) --}}
<div id="crudDrawerBackdrop" class="overlay-backdrop">
    <div class="drawer-panel arahin-glass-sheet">
        <form id="poiEditorForm" method="POST" action="{{ route('poi.store') }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; justify-content:space-between; height:100%; gap:18px;">
            @csrf
            <input type="hidden" name="_method" id="metodeOveride" value="" />

            <div class="drawer-body" style="display:flex; flex-direction:column; gap:16px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding-bottom:12px; border-bottom:1px solid #EFECE4;">
                    <div>
                        <span style="font-size:11px; font-weight:700; color:#3F6B4F; text-transform:uppercase;">Editor POI (P0) · Wajib Pratinjau Kartu Aplikasi</span>
                        <h2 id="drawerTitle" style="font-size:20px; font-weight:700; margin:2px 0 0 0;">Tambah POI Baru (Status Awal: Draft)</h2>
                    </div>
                    <button type="button" onclick="closeDrawer()" class="arahin-sub" style="width:36px; height:36px; flex:0 0 auto; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div class="split-even">
                    {{-- Kolom kiri: form --}}
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div>
                            <label class="field-label">Nama Tempat (seperti tampil di aplikasi) *</label>
                            <input id="edPoiNama" class="field-input" type="text" name="nama" required placeholder="Contoh: Kopi Keprok Baturraden" />
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <div>
                                <label class="field-label">Kategori Resmi *</label>
                                <select id="edPoiKat" class="field-input" name="kategori_id">
                                    @foreach ($kategoriList as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Status Staging</label>
                                <select class="field-input" name="status">
                                    <option value="draft">Draft (Staging)</option>
                                    <option value="published">Published (Ikut Rilis)</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <div>
                                <label class="field-label">Latitude (klik peta di kanan)</label>
                                <input id="edPoiLat" class="field-input tabular" type="number" step="0.0001" name="lat" required />
                            </div>
                            <div>
                                <label class="field-label">Longitude (klik peta di kanan)</label>
                                <input id="edPoiLon" class="field-input tabular" type="number" step="0.0001" name="lon" required />
                            </div>
                        </div>

                        <div id="geoValidationBox" style="padding:10px 12px; border-radius:12px; font-size:12px; font-weight:600; background:#E5EBDD; color:#3F6B4F;">
                            ✔ Koordinat berada di BBox Banyumas (108.90–109.75 E; -7.75–-7.15 S).
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <div>
                                <label class="field-label">Jam Buka Terstruktur</label>
                                <input class="field-input tabular" type="text" name="jam_buka" placeholder="08:00 – 22:00" />
                            </div>
                            <div>
                                <label class="field-label">Rentang Harga</label>
                                <select class="field-input" name="rentang_harga">
                                    <option value="murah">Murah</option>
                                    <option value="sedang" selected>Sedang</option>
                                    <option value="mahal">Mahal</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="field-label">Fasilitas</label>
                            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                                @foreach (['wifi', 'parkir', 'mushola', 'toilet', 'colokan', 'kuliner'] as $f)
                                    <label style="display:inline-flex; align-items:center; gap:5px; padding:5px 10px; border-radius:9px; background:#F5F4EE; font-size:11.5px; font-weight:600; cursor:pointer;">
                                        <input type="checkbox" name="fasilitas[]" value="{{ $f }}" style="accent-color:#3F6B4F;" />
                                        <span>{{ $f }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="field-label">Foto Asli Lokasi (unggah dari berkas/galeri) — Wajib untuk Publish</label>
                            <div class="foto-drop">
                                <img id="fotoPreview" class="foto-preview hidden" alt="Pratinjau foto POI" />
                                <div id="fotoIkon" class="foto-ikon">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                </div>
                                <div class="foto-meta">
                                    <strong id="fotoNama">Belum ada foto dipilih</strong>
                                    <span>JPG, PNG, WebP, atau GIF · maksimal 4 MB</span>
                                </div>
                                <label class="btn-secondary foto-pilih">
                                    <span>Pilih Foto</span>
                                    <input type="file" id="edPoiFoto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" hidden />
                                </label>
                            </div>
                            <input class="field-input" type="text" id="edPoiAtribusi" name="atribusi_foto" maxlength="200"
                                   placeholder="Atribusi / sumber foto (opsional), mis. Survei Lapangan Arahin" style="margin-top:8px;" />
                        </div>

                        <div>
                            <label class="field-label">Deskripsi Singkat (Maks. 300 karakter)</label>
                            <textarea class="field-textarea" id="edPoiDeskripsi" name="deskripsi" rows="3" maxlength="300" placeholder="Deskripsi lokasi sesuai keadaan lapangan..."></textarea>
                            <div class="tabular" style="margin-top:4px; font-size:11px; color:#737A73; text-align:right;"><span id="sisaKarakter">300</span> karakter tersisa</div>
                        </div>
                    </div>

                    {{-- Kolom kanan: pin peta & pratinjau kartu --}}
                    <div style="display:flex; flex-direction:column; gap:14px;">
                        <div>
                            <label class="field-label">Pilih Pin Koordinat di Peta Purwokerto–Banyumas</label>
                            <div id="interactivePinMap" style="height:155px; border-radius:16px; background:#F5F4EE; border:1px solid #D8CBB5; position:relative; overflow:hidden; cursor:crosshair;">
                                <svg style="width:100%; height:100%;" viewBox="0 0 340 155" fill="none">
                                    <rect x="14" y="14" width="312" height="127" rx="12" stroke="#3F6B4F" stroke-dasharray="4 4" fill="rgba(229,235,221,0.2)"/>
                                    <path d="M 0 110 L 340 95" stroke="#FAFAF7" stroke-width="8"/>
                                    <path d="M 165 0 L 175 155" stroke="#FAFAF7" stroke-width="8"/>
                                    <circle id="mapPinDot" cx="170" cy="78" r="8" fill="#3F6B4F" stroke="#FAFAF7" stroke-width="2.5"/>
                                </svg>
                                <span class="arahin-glass" style="position:absolute; bottom:8px; left:8px; padding:3px 8px; border-radius:7px; font-size:10.5px; font-weight:600;">Klik area peta untuk memindahkan pin</span>
                            </div>
                        </div>

                        <div class="arahin-sub" style="padding:14px; border-radius:20px;">
                            <div style="font-size:11px; font-weight:700; color:#3F6B4F; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:10px;">Pratinjau Kartu POI di Aplikasi Mobile Arahin</div>
                            <div class="arahin-card" style="padding:12px; border-radius:20px;">
                                <div style="height:92px; border-radius:14px; background:#F5F4EE; border:1px solid #D8CBB5; padding:10px; display:flex; flex-direction:column; justify-content:space-between; position:relative; overflow:hidden;">
                                    <svg style="position:absolute; inset:0; width:100%; height:100%;" viewBox="0 0 260 92" fill="none">
                                        <path d="M -10 72 Q 110 56, 270 24" stroke="#3F6B4F" stroke-width="3" stroke-dasharray="4 4"/>
                                        <circle cx="185" cy="40" r="6" fill="#3F6B4F"/>
                                    </svg>
                                    <span id="previewKatBadge" style="position:relative; z-index:5; align-self:flex-start; padding:3px 9px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:11px; font-weight:700;">Kategori</span>
                                    <span class="arahin-glass tabular" style="position:relative; z-index:5; align-self:flex-end; padding:2px 8px; border-radius:7px; font-size:11px; font-weight:600; color:#3F6B4F;">2,1 km · 7 min</span>
                                </div>
                                <div style="margin-top:10px; display:flex; align-items:center; justify-content:space-between;">
                                    <div id="previewPoiTitle" style="font-size:15px; font-weight:700; color:#202420;">Nama Destinasi / POI</div>
                                    <span class="tabular" style="display:inline-flex; align-items:center; gap:3px; font-size:12px; font-weight:700;">★ 4.7</span>
                                </div>
                                <div style="font-size:12px; color:#737A73; margin-top:2px;">Purwokerto &amp; Banyumas</div>
                                <div style="margin-top:10px; display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <div class="btn-secondary" style="height:34px; display:flex; align-items:center; justify-content:center; font-size:12px; border-radius:10px;">Add to Plan</div>
                                    <div class="btn-primary" style="height:34px; display:flex; align-items:center; justify-content:center; font-size:12px; border-radius:10px;">Navigate</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="drawer-footer" style="display:flex; gap:10px; padding-top:6px;">
                <button type="button" onclick="closeDrawer()" class="btn-secondary" style="flex:1; height:44px; font-size:13.5px;">Batal</button>
                <button type="submit" class="btn-primary" style="flex:1.6; height:44px; font-size:13.5px;">Simpan Perubahan ke Staging</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.KATEGORI_DATA = @json($kategoriList->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama]));

    // Isi/bersihkan blok foto pada drawer (dipakai openPoiDrawer di layout).
    window.setDrawerFotoInfo = function (url, nama, atribusi) {
        const img = document.getElementById('fotoPreview');
        const ikon = document.getElementById('fotoIkon');
        const nm = document.getElementById('fotoNama');
        const atr = document.getElementById('edPoiAtribusi');
        const input = document.getElementById('edPoiFoto');

        if (input) input.value = '';

        if (img && ikon) {
            if (url) { img.src = url; img.classList.remove('hidden'); ikon.classList.add('hidden'); }
            else { img.removeAttribute('src'); img.classList.add('hidden'); ikon.classList.remove('hidden'); }
        }

        if (nm) nm.textContent = nama || 'Belum ada foto dipilih';
        if (atr) atr.value = atribusi || '';
    };

    // Pratinjau langsung saat berkas foto dipilih dari galeri/berkas.
    document.addEventListener('change', function (e) {
        if (e.target.id !== 'edPoiFoto') return;

        const berkas = e.target.files && e.target.files[0];
        if (!berkas) return;

        const img = document.getElementById('fotoPreview');
        const ikon = document.getElementById('fotoIkon');
        const nm = document.getElementById('fotoNama');

        if (img) { img.src = URL.createObjectURL(berkas); img.classList.remove('hidden'); }
        if (ikon) ikon.classList.add('hidden');
        if (nm) nm.textContent = berkas.name;
    });

    // Sisa karakter deskripsi.
    document.addEventListener('input', function (e) {
        if (e.target.id !== 'edPoiDeskripsi') return;

        const sisa = document.getElementById('sisaKarakter');
        if (sisa) sisa.textContent = Math.max(0, 300 - e.target.value.length);
    });

    // Pindahkan pin & perbarui koordinat saat peta diklik.
    document.addEventListener('click', function (e) {
        const pinMap = e.target.closest('#interactivePinMap');
        if (!pinMap) return;

        const rect = pinMap.getBoundingClientRect();
        const relX = Math.max(0.05, Math.min(0.95, (e.clientX - rect.left) / rect.width));
        const relY = Math.max(0.05, Math.min(0.95, (e.clientY - rect.top) / rect.height));
        const lat = Number((-7.29 - relY * 0.16).toFixed(4));
        const lon = Number((109.15 + relX * 0.16).toFixed(4));

        const latInput = document.getElementById('edPoiLat');
        const lonInput = document.getElementById('edPoiLon');
        const dot = document.getElementById('mapPinDot');

        if (latInput && lonInput) { latInput.value = lat; lonInput.value = lon; }
        if (dot) { dot.setAttribute('cx', Math.round(relX * 340)); dot.setAttribute('cy', Math.round(relY * 155)); }

        const dalam = (lon >= 108.90 && lon <= 109.75 && lat >= -7.75 && lat <= -7.15);
        const box = document.getElementById('geoValidationBox');
        if (box) {
            box.style.background = dalam ? '#E5EBDD' : 'rgba(184,111,82,0.16)';
            box.style.color = dalam ? '#3F6B4F' : '#B86F52';
            box.textContent = dalam
                ? '✔ Koordinat berada di BBox Banyumas (108.90–109.75 E; -7.75–-7.15 S).'
                : '✘ Ditolak: Koordinat berada di luar batas BBox area offline Banyumas!';
        }
    });

    document.addEventListener('input', function (e) {
        if (e.target.id === 'edPoiNama') {
            const t = document.getElementById('previewPoiTitle');
            if (t) t.textContent = e.target.value.trim() || 'Nama Destinasi / POI';
        }
    });

    document.addEventListener('change', function (e) {
        if (e.target.id === 'edPoiKat') {
            const badge = document.getElementById('previewKatBadge');
            const kat = window.KATEGORI_DATA.find(k => String(k.id) === String(e.target.value));
            if (badge && kat) badge.textContent = kat.nama;
        }
    });
</script>