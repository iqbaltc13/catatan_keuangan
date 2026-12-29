@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Tambah User</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4"><input type="search" name="search" class="form-control" placeholder="Cari nama / email..." value="{{ $search }}"></div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-dark flex-fill">Cari</button>
                <a href="{{ route('users') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover table-centered mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Dibuat</th><th style="width:100px"></th></tr>
                </thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u->name }} @if ($u->id === auth()->id()) <span class="badge bg-soft-primary text-primary">Anda</span> @endif</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge bg-{{ $u->isAdmin() ? 'danger' : 'secondary' }}">{{ $u->role }}</span></td>
                        <td><span class="badge bg-{{ $u->is_active ? 'success' : 'warning' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-nowrap">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('users.edit', $u->id) }}" class="action-icon"><i class="mdi mdi-square-edit-outline"></i></a>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="d-inline" onsubmit="return confirm('Hapus user ini? Transaksinya tetap tersimpan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link action-icon p-0 border-0"><i class="mdi mdi-delete"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada user.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
