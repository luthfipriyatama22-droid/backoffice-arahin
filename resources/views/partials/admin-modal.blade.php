{{-- Modal sunting akun admin — dibuka dari ikon pensil di layar Akun Admin --}}
<div id="adminModalPanel" class="modal-card arahin-glass-sheet hidden">
    <form id="adminEditForm" method="POST" action="" style="display:flex; flex-direction:column; gap:14px;">
        @csrf
        @method('PUT')

        <div style="display:flex; align-items:center; justify-content:space-between;">
            <span style="padding:3px 9px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:11px; font-weight:700;">SUNTING AKUN ADMIN</span>
            <button type="button" onclick="closeAdminModal()" class="arahin-sub" style="width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div>
            <h3 style="font-size:20px; font-weight:700; margin:0;">Sunting Akun Admin</h3>
            <p style="font-size:13px; color:#737A73; margin:4px 0 0 0;">
                Perbarui identitas, peran (RBAC), status, serta kata sandi dan PIN 2FA akun.
                Biarkan kolom sandi/PIN kosong bila tidak ingin mengubahnya.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label class="field-label">Nama Admin *</label>
                <input id="adminEditNama" class="field-input" name="name" required placeholder="Nama admin" />
            </div>
            <div>
                <label class="field-label">Surel (Gmail) *</label>
                <input id="adminEditSurel" class="field-input" type="email" name="surel" required placeholder="nama@arahin.id" />
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label class="field-label">Peran (RBAC) *</label>
                <select id="adminEditPeran" class="field-input" name="peran">
                    @foreach (\App\Support\Peran::semua() as $p)
                        <option value="{{ $p }}">{{ \App\Support\Peran::label($p) }}</option>
                    @endforeach
                </select>
                <input type="hidden" id="adminEditPeranKunci" name="peran" disabled />
                <div id="adminEditPeranCatatan" class="hidden" style="font-size:11px; color:#8C682B; margin-top:4px;">
                    Peran akun Anda sendiri tidak dapat diubah.
                </div>
            </div>
            <div>
                <label class="field-label">Status Akun</label>
                <select id="adminEditAktif" class="field-input" name="aktif">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label class="field-label">Kata Sandi Baru</label>
                <input class="field-input" name="password" type="text" minlength="6" placeholder="biarkan kosong" />
            </div>
            <div>
                <label class="field-label">PIN Baru (6 digit)</label>
                <input class="field-input tabular" name="pin" type="text" inputmode="numeric" maxlength="6" pattern="[0-9]{6}"
                       placeholder="biarkan kosong" style="letter-spacing:0.14em;"
                       oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)" />
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="button" onclick="closeAdminModal()" class="btn-secondary" style="flex:1; height:42px; font-size:13px;">Batal</button>
            <button type="submit" class="btn-primary" style="flex:1.5; height:42px; font-size:13px;">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    function openAdminModal(id) {
        const data = (window.ADMIN_DATA || {})[id];
        const backdrop = document.getElementById('modalBackdrop');
        if (!data || !backdrop) return;

        document.getElementById('releaseModalPanel')?.classList.add('hidden');
        document.getElementById('mergeModalPanel')?.classList.add('hidden');
        document.getElementById('adminModalPanel')?.classList.remove('hidden');

        document.getElementById('adminEditForm').action = '/akun-admin/' + id;
        document.getElementById('adminEditNama').value = data.nama;
        document.getElementById('adminEditSurel').value = data.surel;
        document.getElementById('adminEditAktif').value = data.aktif ? '1' : '0';

        const pilih = document.getElementById('adminEditPeran');
        const kunci = document.getElementById('adminEditPeranKunci');
        const catatan = document.getElementById('adminEditPeranCatatan');
        pilih.value = data.peran;

        if (data.diri) {
            pilih.disabled = true;
            kunci.disabled = false;
            kunci.value = data.peran;
            catatan?.classList.remove('hidden');
        } else {
            pilih.disabled = false;
            kunci.disabled = true;
            catatan?.classList.add('hidden');
        }

        backdrop.classList.add('open');
    }

    function closeAdminModal() {
        document.getElementById('modalBackdrop')?.classList.remove('open');
    }
</script>
