@if ($paginator->total() > 0)
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
        <div class="text-muted">Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</div>
        <div>{{ $paginator->links('pagination::default') }}</div>
    </div>
@endif
