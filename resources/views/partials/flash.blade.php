@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        {{ session('success') }}
    </div>
@endif

@if (session('import_errors'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong>Sebagian baris dilewati:</strong>
        <ul class="mb-0">
            @foreach (array_slice(session('import_errors'), 0, 20) as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        @if (count(session('import_errors')) > 20)
            <small>... dan {{ count(session('import_errors')) - 20 }} lainnya.</small>
        @endif
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
