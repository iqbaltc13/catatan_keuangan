@props(['col', 'label'])
@php
    $curKey = request()->attributes->get('sort_key');
    $curDir = request()->attributes->get('sort_dir', 'asc');
    $active = $curKey === $col;
    $next   = ($active && $curDir === 'asc') ? 'desc' : 'asc';
    $url    = request()->fullUrlWithQuery(['sort' => $col, 'dir' => $next, 'page' => null]);
@endphp
<th {{ $attributes }}>
    <a href="{{ $url }}" class="text-reset text-nowrap">
        {{ $label }}
        @if ($active)
            <i class="mdi mdi-arrow-{{ $curDir === 'asc' ? 'up' : 'down' }}"></i>
        @else
            <i class="mdi mdi-unfold-more-horizontal text-muted"></i>
        @endif
    </a>
</th>
