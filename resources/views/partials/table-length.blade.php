@php $cur = request()->attributes->get('per_page', 25); @endphp
<form method="GET" class="table-length-form d-inline-flex align-items-center gap-1 data-ajax-form">
    @foreach (request()->except(['per_page', 'page']) as $k => $v)
        @if (is_scalar($v)) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
    @endforeach
    <span class="text-muted">Tampilkan</span>
    <select name="per_page" class="form-select form-select-sm w-auto" onchange="this.form.requestSubmit()">
        @foreach (\App\Support\TableQuery::PER_PAGE_OPTIONS as $n)
            <option value="{{ $n }}" @selected($cur === $n)>{{ $n }}</option>
        @endforeach
    </select>
    <span class="text-muted">data per halaman</span>
</form>
