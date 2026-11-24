@props(['titre' => null])

<div {{ $attributes->merge(['class' => 'rz-card']) }}>
    @if ($titre)
        <h2 class="rz-card__title">{{ $titre }}</h2>
    @endif
    {{ $slot }}
</div>