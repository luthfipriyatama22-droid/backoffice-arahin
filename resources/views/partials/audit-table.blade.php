<div class="table-wrap arahin-card">
    <table class="arahin-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Admin</th>
                <th>Aksi</th>
                <th>Entitas</th>
                <th>Nilai Lama → Nilai Baru</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($log as $l)
                <tr>
                    <td class="tabular" style="font-size:12px; color:#737A73; white-space:nowrap;">{{ optional($l->waktu)->format('d M Y · H:i') }}</td>
                    <td style="font-weight:600;">{{ $l->admin_nama ?? '(sistem)' }} <span style="color:#737A73; font-weight:500;">({{ $l->peran ?? '-' }})</span></td>
                    <td>
                        <span style="padding:3px 9px; border-radius:7px; background:#E5EBDD; color:#3F6B4F; font-size:11px; font-weight:700; text-transform:uppercase;">{{ $l->aksi }}</span>
                    </td>
                    <td class="tabular">{{ $l->entitas }} #{{ $l->entitas_id ?? '-' }}</td>
                    <td style="font-family:monospace; font-size:11.5px; color:#202420;">
                        <span style="color:#737A73;">{{ $l->nilai_lama ?? 'null' }}</span> → <span style="color:#3F6B4F; font-weight:600;">{{ $l->nilai_baru ?? 'null' }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#737A73;">Belum ada catatan audit.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>