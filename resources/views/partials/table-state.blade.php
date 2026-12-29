@foreach (['sort', 'dir', 'per_page'] as $k)
    @if (request()->filled($k)) <input type="hidden" name="{{ $k }}" value="{{ request($k) }}"> @endif
@endforeach
