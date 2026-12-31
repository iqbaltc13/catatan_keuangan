@extends('layouts.app')
@section('title', 'Transaksi')
@section('page-title', 'Transaksi')

@section('actions')
    <a href="{{ route('transaksi.import') }}" class="btn btn-soft-secondary me-1"><i class="mdi mdi-file-excel me-1"></i>Import Excel</a>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Tambah</a>
@endsection

@section('content')
@php
    $typeBadge = ['pemasukan' => 'success', 'pengeluaran' => 'danger', 'pindah' => 'info'];
    $srcBadge  = ['telegram' => 'info', 'excel' => 'success', 'manual' => 'secondary'];
@endphp
<div class="card">
    <div class="card-body">
        <div class="mb-2">
            <a href="{{ route('transaksi', ['from' => today()->toDateString(), 'to' => today()->toDateString()]) }}" class="btn btn-xs btn-light">Hari ini</a>
            <a href="{{ route('transaksi', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->endOfMonth()->toDateString()]) }}" class="btn btn-xs btn-light">Bulan ini</a>
        </div>

        {{-- form filter: data-ajax-form adalah ATRIBUT, bukan class --}}
        <form method="GET" class="row g-2 mb-3" data-ajax-form>
            @include('partials.table-state')
            <div class="col-md-2"><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}" title="Dari tanggal"></div>
            <div class="col-md-2"><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}" title="Sampai tanggal"></div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">Semua tipe</option>
                    @foreach (['pemasukan', 'pengeluaran', 'pindah'] as $t)
                        <option value="{{ $t }}" @selected(($filters['type'] ?? '') === $t)>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="account_id" class="form-select">
                    <option value="">Semua akun</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}" @selected(($filters['account_id'] ?? '') == $a->id)>{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select">
                    <option value="">Semua kategori</option>
                    <option value="none" @selected(($filters['category_id'] ?? '') === 'none')>- Tanpa kategori -</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(($filters['category_id'] ?? '') == $c->id)>{{ $c->name }} ({{ $c->type }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="source" class="form-select">
                    <option value="">Semua sumber</option>
                    @foreach (['telegram', 'excel', 'manual'] as $s)
                        <option value="{{ $s }}" @selected(($filters['source'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><input type="search" name="search" class="form-control" placeholder="Cari nama / keterangan..." value="{{ $filters['search'] ?? '' }}"></div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-dark flex-fill">Filter</button>
                <a href="{{ route('transaksi') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        {{-- pembungkus: jumlah data + total + tabel + footer --}}
        <div data-ajax-table>
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                @include('partials.table-length')
                <div class="text-muted">
                    Sesuai filter &mdash; pemasukan: <strong class="text-success">{{ rupiah($totalIncome) }}</strong>,
                    pengeluaran: <strong class="text-danger">{{ rupiah($totalExpense) }}</strong>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-centered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px">No</th>
                            <x-sort-th col="date" label="Tanggal" />
                            <x-sort-th col="type" label="Tipe" />
                            <x-sort-th col="title" label="Nama / Keterangan" />
                            <x-sort-th col="account" label="Akun" />
                            <x-sort-th col="category" label="Kategori" />
                            <x-sort-th col="amount" label="Jumlah" class="text-end" />
                            <x-sort-th col="source" label="Sumber" />
                            <th style="width:100px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td class="text-muted">{{ $transactions->firstItem() + $loop->index }}</td>
                            <td class="text-nowrap">{{ $t->date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $typeBadge[$t->type] ?? 'secondary' }}">{{ $t->type }}</span></td>
                            <td>
                                {{ $t->label }}
                                @if (!is_null($t->quantity)) <small class="text-muted">({{ (float) $t->quantity }} {{ $t->unit }})</small> @endif
                                @if ($t->title && $t->descriptions) <br><small class="text-muted">{{ $t->descriptions }}</small> @endif
                            </td>
                            <td>
                                {{ $t->account?->name ?? '-' }}
                                @if ($t->targetAccount) <i class="mdi mdi-arrow-right"></i> {{ $t->targetAccount->name }} @endif
                            </td>
                            <td>{{ $t->category?->name }}</td>
                            <td class="text-end {{ $t->type === 'pemasukan' ? 'text-success' : ($t->type === 'pengeluaran' ? 'text-danger' : '') }}">{{ rupiah($t->amount) }}</td>
                            <td>
                                <span class="badge bg-{{ $srcBadge[$t->source] ?? 'secondary' }}" @if($t->telegramMessage) title="{{ $t->telegramMessage->effective_text }}" @endif>{{ $t->source }}</span>
                                @if ($t->is_locked) <i class="mdi mdi-lock-outline text-muted" title="Sudah diedit manual"></i> @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('transaksi.edit', $t->id) }}" class="action-icon"><i class="mdi mdi-square-edit-outline"></i></a>
                                <form method="POST" action="{{ route('transaksi.destroy', $t->id) }}" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link action-icon p-0 border-0"><i class="mdi mdi-delete"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @include('partials.table-footer', ['paginator' => $transactions])
        </div>
    </div>
</div>
@endsection
