@props(['statut' => 'neutre', 'libelle' => null])

@php
    $classes = [
        'actif'      => 'rz-badge--success',
        'active'     => 'rz-badge--success',
        'inactif'    => 'rz-badge--danger',
        'inactive'   => 'rz-badge--danger',
        'terminee'   => 'rz-badge--neutre',
        'annulee'    => 'rz-badge--danger',
        'en_attente' => 'rz-badge--warning',
        'valide'     => 'rz-badge--success',
        'rejete'     => 'rz-badge--danger',
        'neutre'     => 'rz-badge--neutre',
    ];
    $classe = $classes[$statut] ?? $classes['neutre'];
@endphp

<span class="rz-badge {{ $classe }}">
    {{ $libelle ?? $statut }}
</span>