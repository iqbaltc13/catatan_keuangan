@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Kategori')

@section('actions')
    <a href="{{ route('category.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Tambah Kategori</a>
@endsection

@section('content')
@php $typeBadge = ['pengeluaran' => 'danger', 'pemasukan' => 'success', 'pindah' => 'info']; @endphp
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3 data-ajax-form">
            @include('partials.table-state')
            <div class="col-md-3">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua tipe</option>
                    @foreach (['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan', 'pindah' => 'Pindah saldo'] as $v => $l)
                        <option value="{{ $v }}" @selected($type === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div data-ajax-table>
            <div data-ajax-form class="mb-2">@include('partials.table-length')</div>


            <div class="table-responsive">
                <table class="table table-striped table table-hover table-centered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px">No</th>
                            <x-sort-th col="name" label="Nama" />
                            <x-sort-th col="type" label="Tipe" />
                            <x-sort-th col="descriptions" label="Keterangan" />
                            <th style="width:100px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($categories as $c)
                        <tr>
                            <td class="text-muted">{{ $categories->firstItem() + $loop->index }}</td>
                            <td><a href="{{ route('transaksi', ['category_id' => $c->id]) }}">{{ $c->name }}</a></td>
                            <td><span class="badge bg-{{ $typeBadge[$c->type] ?? 'secondary' }}">{{ $c->type }}</span></td>
                            <td>{{ $c->descriptions }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('category.edit', $c->id) }}" class="action-icon"><i class="mdi mdi-square-edit-outline"></i></a>
                                <form method="POST" action="{{ route('category.destroy', $c->id) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Transaksi terkait menjadi tanpa kategori.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link action-icon p-0 border-0"><i class="mdi mdi-delete"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @include('partials.table-footer', ['paginator' => $categories])
        </div>
    </div>
</div>
@endsection
