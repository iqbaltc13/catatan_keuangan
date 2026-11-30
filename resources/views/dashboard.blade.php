@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@if ($pendingChats > 0)
    <div class="alert alert-info">
        Ada <strong>{{ $pendingChats }}</strong> chat Telegram yang belum / gagal diparse.
        <a href="{{ route('telegram-messages.index', ['status' => 'pending']) }}" class="alert-link">Lihat chat mentah</a>
    </div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Total Saldo</h5>
            <h3 class="my-2 {{ $totalBalance < 0 ? 'text-danger' : 'text-primary' }}">{{ rupiah($totalBalance) }}</h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Pemasukan {{ now()->translatedFormat('F Y') }}</h5>
            <h3 class="text-success my-2">{{ rupiah($monthIncome) }}</h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Pengeluaran {{ now()->translatedFormat('F Y') }}</h5>
            <h3 class="text-danger my-2">{{ rupiah($monthExpense) }}</h3>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h4 class="header-title mb-3">Data Sepanjang Waktu</h4>
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <p class="mb-2">Saldo per akun</p>
                <canvas id="balanceChart"></canvas>
            </div>
            <div class="col-md-4 mb-3">
                <p class="mb-2">Pemasukan: <strong>{{ rupiah($totalIncome) }}</strong></p>
                <canvas id="incomeChart"></canvas>
            </div>
            <div class="col-md-4 mb-3">
                <p class="mb-2">Pengeluaran: <strong>{{ rupiah($totalExpense) }}</strong></p>
                <canvas id="expenseChart"></canvas>
            </div>
        </div>
        <small class="text-muted">Klik irisan grafik untuk melihat daftar transaksinya.</small>
    </div>
</div>
@endsection

@push('scripts')
@include('partials.charts')
<script>
    const acc = @json($chartData), inc = @json($chartIncomeData), exp = @json($chartExpenseData);
    renderDoughnut('balanceChart', acc, i => acc.ids[i] ? @json(route('transaksi')) + '?account_id=' + acc.ids[i] : null);
    renderDoughnut('incomeChart', inc, i => inc.ids[i] ? @json(route('transaksi')) + '?type=pemasukan&category_id=' + inc.ids[i] : null);
    renderDoughnut('expenseChart', exp, i => exp.ids[i] ? @json(route('transaksi')) + '?type=pengeluaran&category_id=' + exp.ids[i] : null);
</script>
@endpush
