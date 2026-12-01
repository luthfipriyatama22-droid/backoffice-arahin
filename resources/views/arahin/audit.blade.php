@extends('layouts.arahin')

@section('content')
<div class="arahin-sub" style="padding:12px 16px; border-radius:14px; font-size:12.5px; color:#737A73; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
    <span>Audit log bersifat <strong>append-only (tidak dapat diubah atau dihapus)</strong> sesuai aturan integritas data ARAHIN.</span>
    <form method="GET" action="{{ route('audit.index') }}" style="display:flex; gap:8px; align-items:center;">
        <select name="entitas" onchange="this.form.submit()" class="field-input" style="height:34px; font-size:12.5px; width:auto;">
            <option value="">Semua entitas</option>
            @foreach ($entitasList as $e)
                <option value="{{ $e }}" @selected($filter['entitas'] === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary" style="height:34px; padding:0 12px; font-size:12px;">Filter</button>
    </form>
</div>

@include('partials.audit-table', ['log' => $log])
@endsection
