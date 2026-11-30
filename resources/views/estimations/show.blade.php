@extends('layouts.app', ['title' => __('messages.estimation.titre') . ' — ' . $campagne->nom])

@section('content')
    <x-carte :titre="__('messages.estimation.titre') . ' — ' . $campagne->nom">
        <dl class="rz-dl">
            <dt>{{ __('messages.parcelle.titre') }}</dt>
            <dd>{{ $campagne->parcelle?->code }} — {{ $campagne->parcelle?->nom }}</dd>

            <dt>{{ __('messages.variete.titre') }}</dt>
            <dd>{{ $campagne->variete?->nom }}</dd>

            <dt>{{ __('messages.campagne.statut') }}</dt>
            <dd>
                <x-badge :statut="$campagne->statut->value"
                         :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
            </dd>
        </dl>

        @if (auth()->user()->role?->value === 'responsable')
            <form method="POST" action="{{ route('estimations.recalculer', $campagne) }}" style="margin-top: 1rem">
                @csrf
                <x-bouton type="primary">{{ __('messages.estimation.recalculer') }}</x-bouton>
            </form>
        @endif
    </x-carte>

    @if ($prediction)
        <x-carte :titre="__('messages.estimation.valeur')">
            <div class="rz-estimation">
                <div class="rz-estimation__valeur">{{ $prediction->valeur }} kg</div>
                <div class="rz-estimation__bornes">
                    {{ __('messages.estimation.borne_basse') }} : {{ $prediction->borne_basse }} kg
                    &nbsp;|&nbsp;
                    {{ __('messages.estimation.borne_haute') }} : {{ $prediction->borne_haute }} kg
                </div>
                <div class="rz-estimation__statut">
                    @if ($prediction->metriques['fiable'] ?? false)
                        <x-badge statut="actif" :libelle="__('messages.estimation.fiable')" />
                    @else
                        <x-badge statut="warning"
                                 :libelle="__('messages.estimation.indicatif', ['n' => \App\Services\EstimationService::SEUIL_N])" />
                    @endif
                </div>
            </div>

            {{-- Barre visuelle : valeur dans la fourchette --}}
            <div class="rz-estimation__barre">
                <div class="rz-estimation__barre-basse"></div>
                <div class="rz-estimation__barre-haute"></div>
                <div class="rz-estimation__barre-marqueur"></div>
            </div>
        </x-carte>

        <x-carte :titre="__('messages.estimation.metriques')">
            <div class="rz-stats-grid">
                <div class="rz-stat">
                    <div class="rz-stat__valeur">{{ $prediction->nb_campagnes }}</div>
                    <div class="rz-stat__label">{{ __('messages.estimation.nb_campagnes') }}</div>
                </div>
                <div class="rz-stat">
                    <div class="rz-stat__valeur">{{ \App\Services\EstimationService::SEUIL_N }}</div>
                    <div class="rz-stat__label">{{ __('messages.estimation.seuil_n') }}</div>
                </div>
                <div class="rz-stat">
                    <div class="rz-stat__valeur">{{ $prediction->metriques['gravite_moyenne'] ?? '0' }}</div>
                    <div class="rz-stat__label">{{ __('messages.estimation.gravite_moyenne') }}</div>
                </div>
                <div class="rz-stat">
                    <div class="rz-stat__valeur">{{ $prediction->version_modele }}</div>
                    <div class="rz-stat__label">{{ __('messages.estimation.version_modele') }}</div>
                </div>
            </div>

            <details style="margin-top: 1rem">
                <summary>{{ __('messages.estimation.metriques') }}</summary>
                <pre class="rz-pre">{{ json_encode($prediction->metriques, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </details>
        </x-carte>
    @else
        <x-alerte type="info" :message="__('messages.estimation.aucune')" />
    @endif
@endsection