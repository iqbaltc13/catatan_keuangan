        <div class="mb-2">@include('partials.table-length')</div>

        <div class="table-responsive">
            <table class="table table-striped table table-hover table-centered mb-0">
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
