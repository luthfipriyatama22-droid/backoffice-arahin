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
                        <div style="display:inline-flex; gap:6px;">
                            <form method="POST" action="{{ route('admin.toggle', $u) }}">
                                @csrf
                                <button type="submit" class="btn-secondary" style="height:30px; padding:0 12px; font-size:12px; border-radius:9px;">{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <details style="display:inline-block;">
                                <summary class="btn-danger" style="height:30px; padding:0 12px; font-size:12px; border-radius:9px; display:inline-flex; align-items:center; list-style:none;">Reset Sandi</summary>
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
    Catatan Integritas (CRUD ARAHIN §6.10): Akun yang memiliki jejak audit tidak dapat dihapus permanen, hanya dinonaktifkan.
</div>

<div class="arahin-card" style="padding:20px; border-radius:22px;">
    <h2 style="font-size:17px; font-weight:700; margin:0 0 12px 0;">Tambah Akun Admin</h2>
    <form method="POST" action="{{ route('admin.store') }}" style="display:grid; grid-template-columns:1.2fr 1.4fr 1fr 1fr auto; gap:10px; align-items:end;">
        @csrf
        <div>
            <label class="field-label">Nama</label>
            <input class="field-input" name="name" required placeholder="Nama admin" />
        </div>
        <div>
            <label class="field-label">Surel</label>
            <input class="field-input" type="email" name="surel" required placeholder="nama@arahin.id" />
        </div>
        <div>
            <label class="field-label">Peran</label>
            <select class="field-input" name="peran">
                @foreach (\App\Support\Peran::semua() as $p)
                    <option value="{{ $p }}">{{ \App\Support\Peran::label($p) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label">Kata Sandi</label>
            <input class="field-input" name="password" required placeholder="min. 6 karakter" />
        </div>
        <button type="submit" class="btn-primary" style="height:42px; padding:0 16px; font-size:13px;">Tambah</button>
    </form>
</div>
@endsection
