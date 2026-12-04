{{-- Panel konfirmasi bertema dasbor — menggantikan dialog confirm() bawaan browser.
     Dipakai otomatis oleh setiap form yang punya atribut data-konfirmasi="…". --}}
<div id="konfirmasiPanel" class="modal-card arahin-glass-sheet hidden" style="max-width:430px;">
    <div style="display:flex; flex-direction:column; gap:18px;">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <span id="konfirmasiLabel" style="padding:3px 9px; border-radius:8px; background:#F6E7E0; color:#B86F52; font-size:11px; font-weight:700; letter-spacing:0.04em;">PERHATIAN</span>
            <button type="button" onclick="konfirmasiTutup(false)" class="arahin-sub" style="width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div style="display:flex; gap:14px; align-items:flex-start;">
            <span id="konfirmasiIkon" style="flex:none; width:46px; height:46px; border-radius:16px; display:grid; place-items:center; background:#F6E7E0; color:#B86F52;">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </span>
            <div style="min-width:0;">
                <h3 id="konfirmasiJudul" style="font-size:18px; font-weight:700; margin:0; color:#202420;">Konfirmasi</h3>
                <p id="konfirmasiPesan" style="font-size:13px; line-height:1.6; color:#737A73; margin:6px 0 0 0;"></p>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="button" class="btn-secondary" onclick="konfirmasiTutup(false)" style="flex:1; height:42px; font-size:13px;">Batal</button>
            <button type="button" id="konfirmasiYa" class="btn-primary" onclick="konfirmasiTutup(true)" style="flex:1; height:42px; font-size:13px;">Ya, lanjutkan</button>
        </div>
    </div>
</div>

<script>
    (function () {
        var terjawab = null;

        function sembunyikanPanel() {
            ['releaseModalPanel', 'mergeModalPanel', 'adminModalPanel'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.classList.add('hidden');
            });
        }

        window.konfirmasiAksi = function (pesan, opsi) {
            opsi = opsi || {};

            var backdrop = document.getElementById('modalBackdrop');
            var panel = document.getElementById('konfirmasiPanel');

            // Cadangan bila modal belum ada di halaman ini.
            if (!backdrop || !panel) { return Promise.resolve(window.confirm(pesan)); }

            sembunyikanPanel();

            var bahaya = opsi.bahaya !== false;
            document.getElementById('konfirmasiJudul').textContent = opsi.judul || 'Konfirmasi';
            document.getElementById('konfirmasiPesan').textContent = pesan;
            document.getElementById('konfirmasiLabel').textContent = bahaya ? 'PERHATIAN' : 'KONFIRMASI';
            document.getElementById('konfirmasiLabel').style.background = bahaya ? '#F6E7E0' : '#E5EBDD';
            document.getElementById('konfirmasiLabel').style.color = bahaya ? '#B86F52' : '#3F6B4F';
            document.getElementById('konfirmasiIkon').style.background = bahaya ? '#F6E7E0' : '#E5EBDD';
            document.getElementById('konfirmasiIkon').style.color = bahaya ? '#B86F52' : '#3F6B4F';

            var ya = document.getElementById('konfirmasiYa');
            ya.textContent = opsi.tombol || (bahaya ? 'Ya, hapus' : 'Ya, lanjutkan');
            ya.style.background = bahaya ? '#B86F52' : '#3F6B4F';

            panel.classList.remove('hidden');
            backdrop.classList.add('open');
            setTimeout(function () { ya.focus(); }, 60);

            return new Promise(function (resolve) { terjawab = resolve; });
        };

        window.konfirmasiTutup = function (jawaban) {
            var backdrop = document.getElementById('modalBackdrop');
            document.getElementById('konfirmasiPanel')?.classList.add('hidden');
            backdrop?.classList.remove('open');

            var lanjut = terjawab;
            terjawab = null;
            if (lanjut) lanjut(jawaban === true);
        };

        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            var panel = document.getElementById('konfirmasiPanel');
            if (panel && !panel.classList.contains('hidden')) konfirmasiTutup(false);
        });

        // Semua form ber-atribut data-konfirmasi otomatis memakai panel ini.
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.tagName !== 'FORM') return;

            var pesan = form.getAttribute('data-konfirmasi');
            if (pesan === null) return;

            if (form.dataset.konfirmasiLolos === '1') { delete form.dataset.konfirmasiLolos; return; }

            e.preventDefault();
            e.stopImmediatePropagation();

            window.konfirmasiAksi(pesan, {
                judul: form.getAttribute('data-konfirmasi-judul') || 'Konfirmasi',
                tombol: form.getAttribute('data-konfirmasi-tombol') || null,
                bahaya: form.getAttribute('data-konfirmasi-bahaya') !== '0'
            }).then(function (ok) {
                if (!ok) return;
                form.dataset.konfirmasiLolos = '1';
                if (typeof form.requestSubmit === 'function') { form.requestSubmit(); } else { form.submit(); }
            });
        }, true);
    })();
</script>
