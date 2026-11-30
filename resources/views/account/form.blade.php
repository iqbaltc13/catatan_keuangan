@extends('layouts.app')
@php $editing = (bool) $account; @endphp
@section('title', $editing ? 'Edit Akun' : 'Tambah Akun')
@section('page-title', $editing ? 'Edit Akun' : 'Tambah Akun')

@section('content')
<div class="row"><div class="col-lg-6"><div class="card"><div class="card-body">
    <form method="POST" action="{{ $editing ? route('account.update', $account->id) : route('account.store') }}">
        @csrf
        @if ($editing) @method('PATCH') @endif
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name', $account?->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Saldo awal (Rp)</label>
            <input type="text" name="opening_balance" class="form-control" value="{{ old('opening_balance', $account?->opening_balance ?? 0) }}">
            <small class="text-muted">Saldo sebelum transaksi pertama yang dicatat. Boleh 0.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="descriptions" rows="3" class="form-control">{{ old('descriptions', $account?->descriptions) }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('account') }}" class="btn btn-light">Batal</a>
    </form>
</div></div></div></div>
@endsection
