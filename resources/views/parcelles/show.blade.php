@extends('layouts.app', ['title' => $parcelle->nom])

@section('content')
    <x-carte :titre="$parcelle->nom . ' (' . $parcelle->code . ')'">
        <dl class="rz-dl">
            <dt>{{ __('messages.parcelle.superficie') }}</dt>
            <dd>{{ $parcelle->superficie_ha }} ha</dd>

            <dt>{{ __('messages.parcelle.etat') }}</dt>
            <dd>
                <x-badge :statut="$parcelle->etat->value"
                         :libelle="__('messages.parcelle.etat_' . $parcelle->etat->value)" />
            </dd>

            <dt>{{ __('messages.parcelle.localisation') }}</dt>
            <dd>{{ $parcelle->localisation ?? '—' }}</dd>

            <dt>{{ __('messages.parcelle.exploitation') }}</dt>
            <dd>{{ $parcelle->exploitation?->nom ?? '—' }}</dd>
        </dl>

        @can('update', $parcelle)
            <div style="margin-top:1.5rem">
                <x-bouton :href="route('parcelles.edit', $parcelle)" type="primary">
                    {{ __('messages.admin.modifier') }}
                </x-bouton>
                <x-bouton :href="route('parcelles.index')" type="ghost">
                    {{ __('messages.parcelle.retour') }}
                </x-bouton>
            </div>
        @endcan
    </x-carte>
@endsection