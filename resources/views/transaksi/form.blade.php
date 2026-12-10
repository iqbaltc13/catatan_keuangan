@extends('layouts.app')
@php $t = $transaction; $editing = (bool) $t; @endphp
@section('title', $editing ? 'Edit Transaksi' : 'Tambah Transaksi')
@section('page-title', $editing ? 'Edit Transaksi' : 'Tambah Transaksi')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ $editing ? route('transaksi.update', $t->id) : route('transaksi.store') }}">
                    @csrf
                    @if ($editing) @method('PATCH') @endif

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="date" class="form-control" required value="{{ old('date', $t?->date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label d-block">Tipe</label>
                            @foreach (['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan', 'pindah' => 'Pindah saldo'] as $val => $lbl)
                                <div class="form-check form-check-inline mt-1">
                                    <input class="form-check-input type-radio" type="radio" name="type" id="type-{{ $val }}" value="{{ $val }}"
                                           @checked(old('type', $t?->type ?? 'pengeluaran') === $val)>
                                    <label class="form-check-label" for="type-{{ $val }}">{{ $lbl }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Akun <small class="text-muted" id="account-hint"></small></label>
                            <select name="account_id" class="form-select" required>
                                <option value="">- pilih akun -</option>
                                @foreach ($accounts as $a)
                                    <option value="{{ $a->id }}" @selected(old('account_id', $t?->account_id) == $a->id)>{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="target-wrap">
                            <label class="form-label">Akun tujuan</label>
                            <select name="target_account_id" class="form-select">
                                <option value="">- pilih akun tujuan -</option>
                                @foreach ($accounts as $a)
                                    <option value="{{ $a->id }}" @selected(old('target_account_id', $t?->target_account_id) == $a->id)>{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="category-wrap">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" id="category-select">
                                <option value="">- tanpa kategori -</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}" data-type="{{ $c->type }}" @selected(old('category_id', $t?->category_id) == $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama (barang / toko / sumber)</label>
                        <input type="text" name="title" class="form-control" maxlength="255" value="{{ old('title', $t?->title) }}">
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Qty <small class="text-muted">(opsional)</small></label>
                            <input type="number" step="any" min="0" name="quantity" class="form-control" value="{{ old('quantity', is_null($t?->quantity) ? '' : (float) $t->quantity) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" class="form-control" maxlength="20" placeholder="kg, pcs" value="{{ old('unit', $t?->unit) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="text" name="amount" class="form-control" required placeholder="mis. 120000 atau 120 K" value="{{ old('amount', $t?->amount) }}">
                            <small class="text-muted">Boleh ditulis 120 K, 1,5jt, atau 50.000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="descriptions" rows="3" class="form-control">{{ old('descriptions', $t?->descriptions) }}</textarea>
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('transaksi') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const radios = document.querySelectorAll('.type-radio');
    const targetWrap = document.getElementById('target-wrap');
    const catSelect = document.getElementById('category-select');
    const hint = document.getElementById('account-hint');

    function apply() {
        const type = document.querySelector('.type-radio:checked').value;
        targetWrap.style.display = type === 'pindah' ? '' : 'none';
        hint.textContent = type === 'pindah' ? '(asal)' : '';
        Array.from(catSelect.options).forEach(o => {
            if (!o.value) return;
            const ok = o.dataset.type === type;
            o.hidden = !ok;
            o.disabled = !ok;
            if (!ok && o.selected) catSelect.value = '';
        });
    }
    radios.forEach(r => r.addEventListener('change', apply));
    apply();
})();
</script>
@endpush
