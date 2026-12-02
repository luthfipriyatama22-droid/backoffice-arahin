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
                <th style="text-align:right;">Aksi</th>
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
                    <td style="text-align:right;">
                        <div style="display:inline-flex; align-items:flex-start; justify-content:flex-end; gap:6px; flex-wrap:wrap;">
                            <form method="POST" action="{{ route('admin.toggle', $u) }}">
                                @csrf
                                <button type="submit" class="btn-secondary" style="height:30px; padding:0 12px; font-size:12px; border-radius:9px;">{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>

                            <details style="display:inline-block; text-align:left;">
                                <summary class="btn-secondary btn-summary" style="height:30px; padding:0 12px; font-size:12px; border-radius:9px; display:inline-flex; align-items:center; background:#E5EBDD; border-color:rgba(63,107,79,0.28); color:#294936;">Ubah PIN</summary>
                                <form method="POST" action="{{ route('admin.pin', $u) }}" style="display:flex; gap:6px; margin-top:6px;">
                                    @csrf
                                    <input class="field-input tabular" name="pin" type="text" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="PIN 6 digit" style="height:32px; width:112px; font-size:12px; letter-spacing:0.12em;" oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)" required />
                                    <button type="submit" class="btn-primary" style="height:32px; padding:0 10px; font-size:11px; border-radius:9px;">Simpan</button>
                                </form>
                            </details>

                            <details style="display:inline-block; text-align:left;">
                                <summary class="btn-danger btn-summary" style="height:30px; padding:0 12px; font-size:12px; border-radius:9px; display:inline-flex; align-items:center;">Reset Sandi</summary>
                                <form method="POST" action="{{ route('admin.reset', $u) }}" style="display:flex; gap:6px; margin-top:6px;">
                                    @csrf
                                    <input class="field-input" name="password" type="text" placeholder="Sandi baru" style="height:32px; width:130px; font-size:12px;" required />
                                    <button type="submit" class="btn-secondary" style="height:32px; padding:0 8px; font-size:11px;">OK</button>
                                </form>
                            </details>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="font-size:12px; color:#737A73;">
    Catatan Integritas (CRUD ARAHIN §6.10): Akun yang memiliki jejak audit tidak dapat dihapus permanen, hanya dinonaktifkan. Setiap akun wajib memiliki <strong>PIN 6 digit (2FA)</strong> untuk verifikasi saat masuk dasbor.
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
@endsection
