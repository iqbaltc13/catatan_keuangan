@extends('layouts.app')
@section('title', 'Penyimpanan / Akun')
@section('page-title', 'Penyimpanan / Akun')

@section('actions')
    <a href="{{ route('account.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Tambah Akun</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-centered mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Keterangan</th><th class="text-end">Saldo awal</th><th class="text-end">Saldo saat ini</th><th style="width:100px"></th></tr>
                </thead>
                <tbody>
                @forelse ($accounts as $a)
                    <tr>
                        <td><a href="{{ route('transaksi', ['account_id' => $a->id]) }}">{{ $a->name }}</a></td>
                        <td>{{ $a->descriptions }}</td>
                        <td class="text-end">{{ rupiah($a->opening_balance) }}</td>
                        <td class="text-end fw-bold {{ $a->balance < 0 ? 'text-danger' : '' }}">{{ rupiah($a->balance) }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('account.edit', $a->id) }}" class="action-icon"><i class="mdi mdi-square-edit-outline"></i></a>
                            <form method="POST" action="{{ route('account.destroy', $a->id) }}" class="d-inline" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-link action-icon p-0 border-0"><i class="mdi mdi-delete"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <small class="text-muted">Saldo saat ini = saldo awal + pemasukan - pengeluaran - pindah keluar + pindah masuk (dihitung otomatis).</small>
    </div>
</div>
@endsection
