@extends('layouts.app')
@section('title', 'Import Excel')
@section('page-title', 'Import Transaksi dari Excel')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Baris pertama harus berisi header:</p>
                <p><code>tanggal, tipe, akun, akun_tujuan, kategori, nama, qty, satuan, jumlah, keterangan</code></p>
                <ul class="text-muted">
                    <li><strong>tipe</strong>: pemasukan / pengeluaran / pindah (kosong = pengeluaran)</li>
                    <li><strong>akun</strong>: nama akun yang sudah ada (mis. BCA, Cash). Kosong = akun default Telegram.</li>
                    <li><strong>jumlah</strong>: angka atau teks seperti <code>120 K</code>, <code>1,5jt</code>, <code>50.000</code></li>
                    <li><strong>kategori</strong>: kategori yang belum ada dibuat otomatis</li>
                    <li>Saldo akun dihitung otomatis dari transaksi, tidak perlu diisi.</li>
                </ul>
                <a href="{{ route('transaksi.template') }}" class="btn btn-soft-secondary mb-3"><i class="mdi mdi-download me-1"></i>Unduh template</a>

                <form method="POST" action="{{ route('transaksi.importStore') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">File (.xlsx, .xls, .csv - maks 5 MB)</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <button class="btn btn-primary">Import</button>
                    <a href="{{ route('transaksi') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
