@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)

@section('actions')
    @if ($picker)
        <form method="GET" action="{{ route($route) }}" class="d-flex gap-2 data-ajax-form">
            <input type="{{ $picker['type'] }}" name="{{ $picker['name'] }}" value="{{ $picker['value'] }}" class="form-control"
                   @if ($picker['type'] === 'number') min="2000" max="2100" style="width:110px" @endif>
            <button class="btn btn-dark">Tampilkan</button>
        </form>
    @endif
@endsection

@section('content')
<div class="row">
    <div class="col-md-4"><div class="card"><div class="card-body">
        <h5 class="text-muted fw-normal mt-0">Pemasukan</h5>
        <h3 class="text-success my-2">{{ rupiah($income) }}</h3>
    </div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <h5 class="text-muted fw-normal mt-0">Pengeluaran</h5>
        <h3 class="text-danger my-2">{{ rupiah($expense) }}</h3>
    </div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <h5 class="text-muted fw-normal mt-0">Selisih</h5>
        <h3 class="my-2 {{ $income - $expense < 0 ? 'text-danger' : 'text-primary' }}">{{ rupiah($income - $expense) }}</h3>
    </div></div></div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Pemasukan vs Pengeluaran ({{ $unit }})</h4>
                @if ($rows->isEmpty())
                    <p class="text-muted text-center my-4">Belum ada data.</p>
                @else
                    <canvas id="barChart" height="120"></canvas>
                @endif
            </div>
        </div>

        <div class="card" data-ajax-table>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table table-hover table-centered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">No</th>
                                <x-sort-th col="period" label="Periode" />
                                <x-sort-th col="income" label="Pemasukan" class="text-end" />
                                <x-sort-th col="expense" label="Pengeluaran" class="text-end" />
                                <x-sort-th col="net" label="Selisih" class="text-end" />
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td><a href="{{ $r['link'] }}">{{ $r['label'] }}</a></td>
                                <td class="text-end text-success">{{ rupiah($r['income']) }}</td>
                                <td class="text-end text-danger">{{ rupiah($r['expense']) }}</td>
                                <td class="text-end">{{ rupiah($r['net']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                        </tbody>
                        @if ($rows->isNotEmpty())
                            <tfoot>
                                <tr class="fw-bold">
                                    <td></td>
                                    <td>Total</td>
                                    <td class="text-end">{{ rupiah($income) }}</td>
                                    <td class="text-end">{{ rupiah($expense) }}</td>
                                    <td class="text-end">{{ rupiah($income - $expense) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h4 class="header-title mb-3">Pemasukan per kategori</h4>
            <canvas id="incomeCat"></canvas>
        </div></div>
        <div class="card"><div class="card-body">
            <h4 class="header-title mb-3">Pengeluaran per kategori</h4>
            <canvas id="expenseCat"></canvas>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
@include('partials.charts')
<script>
    const rows = @json($chartRows->values());
    const bar = document.getElementById('barChart');
    if (bar) {
        new Chart(bar, {
            type: 'bar',
            data: {
                labels: rows.map(r => r.short),
                datasets: [
                    { label: 'Pemasukan', data: rows.map(r => r.income), backgroundColor: '#1abc9c' },
                    { label: 'Pengeluaran', data: rows.map(r => r.expense), backgroundColor: '#f1556c' },
                ],
            },
            options: { plugins: { tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + fmtRp(c.parsed.y) } } } },
        });
    }
    const inc = @json($incomeByCategory), exp = @json($expenseByCategory);
    renderDoughnut('incomeCat', inc, i => inc.links[i]);
    renderDoughnut('expenseCat', exp, i => exp.links[i]);
</script>
@endpush
