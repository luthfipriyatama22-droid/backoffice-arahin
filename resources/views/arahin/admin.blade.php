@extends('layouts.arahin')

@section('content')
<div class="table-wrap arahin-card">
    <table class="arahin-table">
        <thead>
            <tr>
                <th>Nama Admin</th>
                <th>Surel</th>
                <th>Peran (RBAC)</th>
                <th>Terakhir Masuk</th>
                <th>Status</th>
                <th class="aksi-col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
                <tr>
                    <td style="font-weight:700;">{{ $u->name }}</td>
                    <td>{{ $u->surel }}</td>
                    <td><span style="padding:4px 10px; border-radius:8px; background:#E5EBDD; color:#3F6B4F; font-size:12px; font-weight:700; text-transform:uppercase;">{{ $u->peran }}</span></td>
                    <td class="tabular" style="color:#737A73;">{{ optional($u->updated_at)->format('d M Y · H:i') ?? '-' }}</td>
                    <td><span style="padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; background:{{ $u->aktif ? '#E5EBDD' : '#F5F4EE' }}; color:{{ $u->aktif ? '#3F6B4F' : '#737A73' }};">{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="aksi-col" style="vertical-align:top;">
                        <div class="aksi-admin">
                            <button type="button" class="icon-btn" title="Sunting akun (nama, surel, peran, sandi, PIN)"
                                    onclick="openAdminModal({{ $u->id }})">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            </button>

                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.destroy', $u) }}"
                                      data-konfirmasi="Hapus akun {{ $u->surel }}? Tindakan ini permanen dan tidak bisa dibatalkan."
                                      data-konfirmasi-judul="Hapus akun admin?"
                                      data-konfirmasi-tombol="Ya, hapus akun">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn-danger" title="Hapus akun">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="font-size:12px; color:#737A73;">
    Klik ikon <strong>pensil</strong> untuk menyunting akun: nama admin, surel (Gmail), peran (RBAC), status akun, kata sandi, dan PIN 2FA.
Ikon <strong>tong sampah</strong> menghapus akun permanen (dengan konfirmasi). Baris akun yang sedang Anda gunakan tidak memiliki ikon hapus dan perannya terkunci.
Semua perubahan tercatat di <strong>Audit Log</strong>.
</div>

<div id="formTambahAdmin" class="arahin-card" style="padding:20px; border-radius:22px;">
    <h2 style="font-size:17px; font-weight:700; margin:0 0 12px 0;">Tambah Akun Admin</h2>
    <form method="POST" action="{{ route('admin.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; align-items:end;">
        @csrf
        <div>
            <label class="field-label">Nama</label>
            <input id="inputNamaAdmin" class="field-input" name="name" value="{{ old('name') }}" required placeholder="Nama admin" />
        </div>
        <div>
            <label class="field-label">Surel</label>
            <input class="field-input" type="email" name="surel" value="{{ old('surel') }}" required placeholder="nama@arahin.id" />
        </div>
        <div>
            <label class="field-label">Peran</label>
            <select class="field-input" name="peran">
                @foreach (\App\Support\Peran::semua() as $p)
                    <option value="{{ $p }}" @selected(old('peran') === $p)>{{ \App\Support\Peran::label($p) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label">Kata Sandi</label>
            <input class="field-input" name="password" required placeholder="min. 6 karakter" />
        </div>
        <div>
            <label class="field-label">PIN (6 Digit)</label>
            <input class="field-input tabular" name="pin" type="text" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required placeholder="6 digit angka" style="letter-spacing:0.14em;" oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)" />
        </div>
        <div>
            <button type="submit" class="btn-primary" style="width:100%; height:42px; padding:0 18px; font-size:13px;">Tambah</button>
        </div>
    </form>
</div>

@php
    $dataAdmin = $users->mapWithKeys(fn ($u) => [$u->id => [
        'nama'  => $u->name,
        'surel' => $u->surel,
        'peran' => $u->peran,
        'aktif' => (bool) $u->aktif,
        'diri'  => $u->id === auth()->id(),
    ]]);
@endphp
<script>
    window.ADMIN_DATA = @json($dataAdmin);
</script>
@endsection
