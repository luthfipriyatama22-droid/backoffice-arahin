@php $jumlahTerbit = \App\Models\Poi::aktif()->where('status', 'published')->count(); @endphp

<div id="modalBackdrop" class="modal-backdrop">
    {{-- Modal buat rilis vN --}}
    <div id="releaseModalPanel" class="modal-card arahin-glass-sheet">
        <form method="POST" action="{{ route('rilis.store') }}" style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="padding:3px 9px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:11px; font-weight:700;">RILIS DATASET BARU</span>
                <button type="button" onclick="closeModal()" class="arahin-sub" style="width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div>
                <h3 style="font-size:20px; font-weight:700; margin:0;">Terbitkan Rilis Dataset Baru</h3>
                <p style="font-size:13px; color:#737A73; margin:4px 0 0 0;">
                    Merakit <code>mapdata.db</code> berisi <strong>{{ $jumlahTerbit }} POI published</strong> dan menonaktifkan rilis yang sedang aktif.
                </p>
            </div>
            <div>
                <label class="field-label">Catatan Rilis / Changelog (Wajib) *</label>
                <textarea class="field-textarea" name="changelog" rows="3" required placeholder="Tuliskan ringkasan perubahan POI, kategori, atau kalibrasi rute..."></textarea>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="closeModal()" class="btn-secondary" style="flex:1; height:42px; font-size:13px;">Batal</button>
                <button type="submit" class="btn-primary" style="flex:1.5; height:42px; font-size:13px;">Terbitkan Rilis</button>
            </div>
        </form>
    </div>

    {{-- Modal gabung duplikat --}}
    <div id="mergeModalPanel" class="modal-card arahin-glass-sheet hidden">
        <form id="mergeForm" method="POST" action="" style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            <input type="hidden" name="tujuan_id" id="mergeTujuanId" value="" />
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <h3 style="font-size:18px; font-weight:700; margin:0;">Gabungkan Entri Duplikat POI</h3>
                <button type="button" onclick="closeModal()" class="arahin-sub" style="width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <p style="font-size:13px; color:#737A73; margin:0; line-height:1.5;">
                Entri <strong id="mergeSrcName">—</strong> akan ditandai sebagai <code>merged</code> ke
                <strong id="mergeTgtName">—</strong> sehingga pencarian dan chatbot tidak bingung.
            </p>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="closeModal()" class="btn-secondary" style="flex:1; height:40px; font-size:13px;">Batal</button>
                <button type="submit" class="btn-primary" style="flex:1.4; height:40px; font-size:13px;">Konfirmasi Gabung</button>
            </div>
        </form>
    </div>

    @include('partials.admin-modal')
    @include('partials.modal-konfirmasi')
    @include('partials.kategori-pindah-modal')
</div>