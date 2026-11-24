@props(['type' => 'primary', 'href' => null])

@php
    $classes = [
        'primary' => 'rz-btn--primary',
        'ghost'   => 'rz-btn--ghost',
        'danger'  => 'rz-btn--danger',
    ];
    $classe = $classes[$type] ?? $classes['primary'];
@endphp

@if ($href)
    <a href="{{ $href }}" class="rz-btn {{ $classe }}" {{ $attributes }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => 'rz-btn ' . $classe]) }}>
        {{ $slot }}
    </button>
@endif