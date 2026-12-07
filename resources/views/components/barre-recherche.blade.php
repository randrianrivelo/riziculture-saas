@props([
    'route',
    'placeholder' => 'Rechercher...',
    'value' => null,
    'preserve' => null,
])

@php
    $queryParameters = $preserve ?? request()->except(['search', 'page']);
@endphp

<form method="GET" action="{{ $route }}" class="rz-form-row" style="margin-bottom: 1rem;">
    @foreach ($queryParameters as $name => $parameter)
        @if (is_scalar($parameter))
            <input type="hidden" name="{{ $name }}" value="{{ $parameter }}">
        @endif
    @endforeach

    <div class="rz-field" style="max-width: 400px;">
        <input
            type="search"
            name="search"
            value="{{ $value ?? request('search') }}"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $placeholder }}"
            class="rz-field__input"
        >
    </div>
    <x-bouton type="primary">Chercher</x-bouton>
    @if (request()->filled('search'))
        <x-bouton :href="request()->fullUrlWithQuery(['search' => null, 'page' => null])" type="ghost">Effacer</x-bouton>
    @endif
</form>
