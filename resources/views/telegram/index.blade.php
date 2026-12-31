@extends('layouts.app')
@section('title', 'Chat Mentah Telegram')
@section('page-title', 'Chat Mentah Telegram')

@section('actions')
    <form method="POST" action="{{ route('telegram-messages.parse-pending') }}" class="d-inline">
        @csrf
        <button class="btn btn-primary"><i class="mdi mdi-cog-play me-1"></i>Parse semua yang pending</button>
    </form>
@endsection

@section('content')
@php
    $badges = ['pending' => 'warning', 'parsed' => 'success', 'failed' => 'danger', 'ignored' => 'secondary'];
@endphp
<div class="card">
    <div class="card-body">
        <div class="mb-3">
            @foreach ($badges as $st => $color)
                <a href="{{ route('telegram-messages.index', ['status' => $st]) }}" class="badge bg-{{ $color }} me-1 p-2">{{ $st }}: {{ $counts[$st] ?? 0 }}</a>
            @endforeach
        </div>

        {{-- form filter: data-ajax-form ada DI SINI --}}
        <form method="GET" class="row g-2 mb-3" data-ajax-form>
            @include('partials.table-state')
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (array_keys($badges) as $st)
                        <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="col-md-2"><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}"></div>
            <div class="col-md-3"><input type="search" name="search" class="form-control" placeholder="Cari isi chat..." value="{{ $filters['search'] ?? '' }}"></div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-dark flex-fill">Filter</button>
                <a href="{{ route('telegram-messages.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        {{-- pembungkus: mencakup pilihan jumlah data + tabel + footer --}}
        <div data-ajax-table>
            <div class="mb-2">@include('partials.table-length')</div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-centered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px">No</th>
                            <x-sort-th col="date" label="Waktu" />
                            <x-sort-th col="sender" label="Pengirim" />
                            <x-sort-th col="text" label="Isi chat" />
                            <x-sort-th col="status" label="Status" />
                            <x-sort-th col="result" label="Hasil" />
                            <th style="width:260px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($messages as $m)
                        <tr>
                            <td class="text-muted">{{ $messages->firstItem() + $loop->index }}</td>
                            <td class="text-nowrap">
                                {{ $m->message_date->timezone(config('app.timezone'))->format('d/m/Y H:i') }}
                                @if ($m->edited_at) <br><small class="text-muted">diedit</small> @endif
                            </td>
                            <td>{{ $m->sender_name }}</td>
                            <td style="white-space: pre-line">{{ $m->effective_text }}
                                @if ($m->corrected_text !== null)
                                    <br><span class="badge bg-soft-warning text-warning" title="Teks asli: {{ $m->text }}">dikoreksi</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $badges[$m->parse_status] ?? 'secondary' }}">{{ $m->parse_status }}</span>
                                @if ($m->parse_note) <br><small class="text-muted">{{ $m->parse_note }}</small> @endif
                            </td>
                            <td>
                                @if ($m->transactions_count) <span class="badge bg-soft-primary text-primary">{{ $m->transactions_count }} transaksi</span> @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-soft-info btn-preview" data-url="{{ route('telegram-messages.preview', $m) }}">Preview</button>
                                <a href="{{ route('telegram-messages.edit', $m) }}" class="btn btn-sm btn-soft-warning">Edit</a>
                                <form method="POST" action="{{ route('telegram-messages.parse', $m) }}" class="d-inline">
                                    @csrf <button class="btn btn-sm btn-soft-primary">Parse</button>
                                </form>
                                @if ($m->parse_status !== 'ignored')
                                    <form method="POST" action="{{ route('telegram-messages.ignore', $m) }}" class="d-inline">
                                        @csrf <button class="btn btn-sm btn-soft-secondary" title="Tandai bukan catatan keuangan">Abaikan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada chat masuk.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @include('partials.table-footer', ['paginator' => $messages])
        </div>
    </div>
</div>

{{-- modal preview: di LUAR pembungkus data-ajax-table --}}
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pratinjau hasil parse (belum disimpan)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewBody"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const modalEl = document.getElementById('previewModal');
    const body = document.getElementById('previewBody');
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    function el(tag, text, cls) {
        const e = document.createElement(tag);
        if (text !== undefined) e.textContent = text;
        if (cls) e.className = cls;
        return e;
    }

    document.addEventListener('click', async ev => {
        const btn = ev.target.closest('.btn-preview');
        if (!btn) return;

        body.replaceChildren(el('p', 'Memuat...'));
        new bootstrap.Modal(modalEl).show();
        try {
            const res = await fetch(btn.dataset.url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            body.replaceChildren();

            const table = el('table', undefined, 'table table-sm table-striped');
            const head = el('tr');
            ['Baris', 'Tipe', 'Nama', 'Qty', 'Jumlah'].forEach(h => head.appendChild(el('th', h)));
            table.appendChild(head);
            data.rows.forEach(r => {
                const tr = el('tr');
                tr.appendChild(el('td', r.line_no));
                tr.appendChild(el('td', r.type === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'));
                tr.appendChild(el('td', r.title));
                tr.appendChild(el('td', r.quantity ? (r.quantity + ' ' + (r.unit || '')) : ''));
                tr.appendChild(el('td', fmt(r.amount)));
                table.appendChild(tr);
            });
            body.appendChild(data.rows.length ? table : el('p', 'Tidak ada baris yang terbaca.', 'text-muted'));

            if (data.skipped.length) {
                body.appendChild(el('h6', 'Baris tidak terbaca:'));
                const ul = el('ul');
                data.skipped.forEach(s => ul.appendChild(el('li', 'Baris ' + s.line_no + ': ' + s.text)));
                body.appendChild(ul);
            }
        } catch (e) {
            body.replaceChildren(el('p', 'Gagal memuat pratinjau.', 'text-danger'));
        }
    });
})();
</script>
@endpush
