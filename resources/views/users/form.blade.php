@extends('layouts.app')
@php $editing = (bool) $user; @endphp
@section('title', $editing ? 'Edit User' : 'Tambah User')
@section('page-title', $editing ? 'Edit User' : 'Tambah User')

@section('content')
<div class="row"><div class="col-lg-6"><div class="card"><div class="card-body">
    <form method="POST" action="{{ $editing ? route('users.update', $user->id) : route('users.store') }}">
        @csrf
        @if ($editing) @method('PATCH') @endif

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name', $user?->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required maxlength="255" value="{{ old('email', $user?->email) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                @foreach (['user' => 'User (catat & lihat transaksi)', 'admin' => 'Admin (+ kelola user)'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('role', $user?->role ?? 'user') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                       @checked(old('is_active', $user?->is_active ?? true))>
                <label class="form-check-label" for="is_active">Akun aktif (bisa login)</label>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Password @if ($editing) <small class="text-muted">(kosongkan jika tidak diubah)</small> @endif</label>
            <input type="password" name="password" class="form-control" autocomplete="new-password" @if (!$editing) required @endif>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi password</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" @if (!$editing) required @endif>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('users') }}" class="btn btn-light">Batal</a>
    </form>
</div></div></div></div>
@endsection
