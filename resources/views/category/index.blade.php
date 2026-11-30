@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Kategori')

@section('actions')
    <a href="{{ route('category.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Tambah Kategori</a>
@endsection

@section('content')
<div class="row">
@foreach (['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan', 'pindah' => 'Pindah saldo'] as $type => $label)
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h4 class="header-title mb-3">{{ $label }}</h4>
            <table class="table table-sm table-centered mb-0">
                @forelse ($categories[$type] ?? [] as $c)
                    <tr>
                        <td>
                            <a href="{{ route('transaksi', ['category_id' => $c->id]) }}">{{ $c->name }}</a>
                            @if ($c->descriptions) <br><small class="text-muted">{{ $c->descriptions }}</small> @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('category.edit', $c->id) }}" class="action-icon"><i class="mdi mdi-square-edit-outline"></i></a>
                            <form method="POST" action="{{ route('category.destroy', $c->id) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Transaksi terkait menjadi tanpa kategori.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-link action-icon p-0 border-0"><i class="mdi mdi-delete"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="text-muted">Belum ada kategori.</td></tr>
                @endforelse
            </table>
        </div></div>
    </div>
@endforeach
</div>
@endsection
