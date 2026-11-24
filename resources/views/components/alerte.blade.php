@props(['type' => 'info', 'message' => null])

@php
    $classes = [
        'info'    => 'rz-alert--info',
        'success' => 'rz-alert--success',
        'danger'  => 'rz-alert--danger',
        'warning' => 'rz-alert--warning',
    ];
    $classe = $classes[$type] ?? $classes['info'];
@endphp

<div class="rz-alert {{ $classe }}" role="alert">
    @if ($message)
        {{ $message }}
    @else
        {{ $slot }}
    @endif
</div>