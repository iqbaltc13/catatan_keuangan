@extends('layouts.app')
@section('title', 'Edit Chat Mentah')
@section('page-title', 'Edit Chat Mentah')

@section('actions')
    <a href="{{ route('telegram-messages.index') }}" class="btn btn-light">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-1">Teks asli dari Telegram</h4>
                <p class="text-muted mb-2">
                    {{ $message->sender_name }} &middot; {{ $message->message_date->timezone(config('app.timezone'))->format('d/m/Y H:i') }}
                </p>
                <pre class="bg-light p-2 rounded mb-0" style="white-space: pre-wrap">{{ $message->text }}</pre>
                @if ($message->corrected_at)
                    <small class="text-muted d-block mt-2">Dikoreksi {{ $message->corrected_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</small>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="header-title">Contoh format</h5>
                <ul class="text-muted mb-0">
                    <li><code>Lele (2) Kg 46 K</code> &mdash; nama, qty, harga</li>
                    <li><code>296k tissue dan puzzle</code> &mdash; harga di depan</li>
                    <li><code>+ Bonus 500k</code> &mdash; awali <code>+</code> untuk pemasukan</li>
                    <li><code>#masuk</code> di baris pertama &mdash; semua baris pemasukan</li>
                    <li>Satu baris = satu transaksi</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('telegram-messages.update', $message) }}" id="edit-form">
                    @csrf @method('PATCH')

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0" for="txt">Teks koreksi</label>
                        <div>
                            <button type="button" class="btn btn-xs btn-soft-success btn-tag" data-tag="#masuk">+ #masuk</button>
                            <button type="button" class="btn btn-xs btn-soft-danger btn-tag" data-tag="#keluar">+ #keluar</button>
                        </div>
                    </div>
                    <textarea id="txt" name="corrected_text" rows="9" class="form-control font-monospace" required maxlength="5000">{{ old('corrected_text', $message->effective_text) }}</textarea>

                    <h5 class="mt-3">Hasil baca (preview)</h5>
                    <div id="result" class="mb-3 text-muted">Memuat...</div>

                    <button class="btn btn-primary">Simpan &amp; parse</button>
                    <a href="{{ route('telegram-messages.index') }}" class="btn btn-light">Batal</a>
                </form>

                @if ($message->corrected_text !== null)
                    <form method="POST" action="{{ route('telegram-messages.reset', $message) }}" class="mt-2"
                          onsubmit="return confirm('Kembalikan ke teks asli dari Telegram?')">
                        @csrf
                        <button class="btn btn-soft-secondary">Kembalikan ke teks asli</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const txt = document.getElementById('txt');
    const out = document.getElementById('result');
    const url = @json(route('telegram-messages.preview-text', $message));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    let timer = null;

    function el(tag, text, cls) {
        const e = document.createElement(tag);
        if (text !== undefined) e.textContent = text;
        if (cls) e.className = cls;
        return e;
    }

    async function preview() {
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ text: txt.value }),
            });
            const data = await res.json();
            out.replaceChildren();
            out.className = 'mb-3';

            if (data.rows.length) {
                const table = el('table', undefined, 'table table-sm table-striped mb-2');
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
                out.appendChild(table);
            } else {
                out.appendChild(el('p', 'Belum ada baris yang terbaca.', 'text-muted mb-2'));
            }

            if (data.skipped.length) {
                const ul = el('ul', undefined, 'text-warning mb-0');
                data.skipped.forEach(s => ul.appendChild(el('li', 'Baris ' + s.line_no + ' tidak terbaca: ' + s.text)));
                out.appendChild(ul);
            }
        } catch (e) {
            out.replaceChildren(el('span', 'Gagal memuat preview.', 'text-danger'));
        }
    }

    function schedule() { clearTimeout(timer); timer = setTimeout(preview, 400); }
    txt.addEventListener('input', schedule);

    document.querySelectorAll('.btn-tag').forEach(btn => btn.addEventListener('click', () => {
        const lines = txt.value.split('\n');
        if (/^#(masuk|keluar)$/i.test((lines[0] || '').trim())) lines.shift();
        txt.value = [btn.dataset.tag, ...lines].join('\n');
        schedule();
    }));

    preview();
})();
</script>
@endpush
