@extends('layouts.app', ['title' => $campagne->nom])

@section('content')
    <x-carte :titre="$campagne->nom">
        <dl class="rz-dl">
            <dt>{{ __('messages.parcelle.titre') }}</dt>
            <dd>{{ $campagne->parcelle?->code }} — {{ $campagne->parcelle?->nom }}</dd>

            <dt>{{ __('messages.variete.titre') }}</dt>
            <dd>{{ $campagne->variete?->nom }}</dd>

            <dt>{{ __('messages.campagne.date_debut') }}</dt>
            <dd>{{ $campagne->date_debut?->format('d/m/Y') }}</dd>

            <dt>{{ __('messages.campagne.date_fin_prevue') }}</dt>
            <dd>{{ $campagne->date_fin_prevue?->format('d/m/Y') }}</dd>

            <dt>{{ __('messages.campagne.statut') }}</dt>
            <dd>
                <x-badge :statut="$campagne->statut->value"
                         :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
            </dd>

            <dt>{{ __('messages.campagne.budget_eau') }}</dt>
            <dd>{{ $campagne->budget_eau_m3 }} m³</dd>

            <dt>{{ __('messages.campagne.eau_utilisee') }}</dt>
            <dd>{{ $eauUtilisee }} m³</dd>

            <dt>{{ __('messages.campagne.eau_restante') }}</dt>
            <dd>{{ $eauRestante }} m³</dd>
        </dl>

        <div class="rz-progress">
            <div class="rz-progress__bar" style="width: {{ $pourcentage }}%"></div>
        </div>
        <p class="rz-progress__label">{{ $pourcentage }} %</p>

        @can('update', $campagne)
            @if ($campagne->statut->value === 'active')
                <form method="POST" action="{{ route('campagnes.cloturer', $campagne) }}" style="margin-top:1rem">
                    @csrf @method('PATCH')
                    <x-bouton type="danger">{{ __('messages.campagne.cloturer') }}</x-bouton>
                </form>
            @endif
        @endcan
    </x-carte>

    @if ($campagne->statut->value === 'active' && in_array(auth()->user()->role?->value, ['responsable', 'technicien'], true))
        <x-carte :titre="__('messages.irrigation.nouvelle')">
            <form method="POST" action="{{ route('campagnes.irrigations.store', $campagne) }}" class="rz-form">
                @csrf

                <x-champ name="volume_m3" type="number" step="0.01" :label="__('messages.irrigation.volume')" required />
                <x-champ name="date_irrigation" type="date" :label="__('messages.irrigation.date')" required />
                <x-champ name="observation" type="textarea" :label="__('messages.irrigation.observation')" />

                <x-bouton type="primary">{{ __('messages.irrigation.enregistrer') }}</x-bouton>
            </form>
        </x-carte>
    @endif

    <x-carte :titre="__('messages.irrigation.historique')">
        <x-tableau :entetes="[
            __('messages.irrigation.date'),
            __('messages.irrigation.volume'),
            __('messages.irrigation.observation'),
        ]">
            @forelse ($campagne->irrigations()->orderByDesc('date_irrigation')->get() as $irrigation)
                <tr>
                    <td>{{ $irrigation->date_irrigation?->format('d/m/Y') }}</td>
                    <td>{{ $irrigation->volume_m3 }} m³</td>
                    <td>{{ $irrigation->observation ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">{{ __('messages.irrigation.aucune') }}</td></tr>
            @endforelse
        </x-tableau>
    </x-carte>
@endsection