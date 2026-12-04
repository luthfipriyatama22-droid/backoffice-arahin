{{-- Panel "Pindahkan & hapus kategori": dipakai saat kategori yang dihapus masih
     dipakai POI. POI dipindahkan ke kategori pengganti, lalu kategori dibuang dari database. --}}
<div id="kategoriPindahPanel" class="modal-card arahin-glass-sheet hidden" style="max-width:470px;">
    <form id="kategoriPindahForm" method="POST" action="" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <span style="padding:3px 9px; border-radius:8px; background:#F6E7E0; color:#B86F52; font-size:11px; font-weight:700; letter-spacing:0.04em;">PINDAHKAN &amp; HAPUS</span>
            <button type="button" onclick="closeModal()" class="arahin-sub" style="width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div>
            <h3 style="font-size:19px; font-weight:700; margin:0; color:#202420;">
                Hapus kategori <span id="kategoriPindahNama" style="color:#B86F52;">—</span>?
            </h3>
            <p id="kategoriPindahInfo" style="font-size:13px; line-height:1.6; color:#737A73; margin:6px 0 0 0;"></p>
        </div>

        <div>
            <label class="field-label" for="kategoriPindahTujuan">Pindahkan POI ke kategori *</label>
            <select id="kategoriPindahTujuan" name="pindah_ke" class="field-input" required></select>
            <p style="font-size:11.5px; color:#737A73; margin:7px 0 0 0; line-height:1.5;">
                POI tidak dihapus — hanya berpindah kategori. Setelah itu baris kategori ini benar-benar dibuang dari database.
            </p>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="button" onclick="closeModal()" class="btn-secondary" style="flex:1; height:42px; font-size:13px;">Batal</button>
            <button type="submit" class="btn-primary" style="flex:1; height:42px; font-size:13px; background:#B86F52;">Pindahkan &amp; hapus</button>
        </div>
    </form>
</div>

<script>
    function openKategoriPindah(id, nama, jumlah) {
        var backdrop = document.getElementById('modalBackdrop');
        var panel = document.getElementById('kategoriPindahPanel');
        if (!backdrop || !panel) return;

        ['releaseModalPanel', 'mergeModalPanel', 'adminModalPanel', 'konfirmasiPanel'].forEach(function (p) {
            document.getElementById(p)?.classList.add('hidden');
        });

        document.getElementById('kategoriPindahNama').textContent = nama;
        document.getElementById('kategoriPindahInfo').innerHTML =
            'Kategori ini masih dipakai <strong>' + jumlah + ' POI</strong>, jadi belum bisa dihapus langsung. ' +
            'Pilih kategori pengganti — POI dipindahkan dulu, lalu kategori ini dihapus dari database.';

        var pilih = document.getElementById('kategoriPindahTujuan');
        pilih.innerHTML = '';

        var data = window.KATEGORI_EDITOR_DATA || {};
        Object.keys(data).forEach(function (k) {
            if (String(k) === String(id)) return;
            var opsi = document.createElement('option');
            opsi.value = k;
            opsi.textContent = data[k].nama + (data[k].grup ? ' · ' + data[k].grup : '');
            pilih.appendChild(opsi);
        });

        document.getElementById('kategoriPindahForm').action = '/kategori/' + id + '/hapus-pindahkan';

        panel.classList.remove('hidden');
        backdrop.classList.add('open');
        setTimeout(function () { pilih.focus(); }, 60);
    }
</script>
