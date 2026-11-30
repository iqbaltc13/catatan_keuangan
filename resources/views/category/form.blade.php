@extends('layouts.app')
@php $editing = (bool) $category; @endphp
@section('title', $editing ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', $editing ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="row"><div class="col-lg-6"><div class="card"><div class="card-body">
    <form method="POST" action="{{ $editing ? route('category.update', $category->id) : route('category.store') }}">
        @csrf
        @if ($editing) @method('PATCH') @endif
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="type" class="form-select" required>
                @foreach (['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan', 'pindah' => 'Pindah saldo'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('type', $category?->type ?? 'pengeluaran') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name', $category?->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="descriptions" rows="3" class="form-control">{{ old('descriptions', $category?->descriptions) }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('category') }}" class="btn btn-light">Batal</a>
    </form>
</div></div></div></div>
@endsection
