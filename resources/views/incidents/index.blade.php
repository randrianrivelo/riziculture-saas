@extends('layouts.app', ['title' => __('messages.incident.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.incident.titre') }}</h1>
        <p class="rz-page-subtitle">Signalements et suivi</p>
    </div>

    <!-- Cartes statistiques -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                <x-lucide-clock class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['en_attente'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.incident.statut_en_attente') }}</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--green">
                <x-lucide-check-circle class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['valide'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.incident.statut_valide') }}</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--red">
                <x-lucide-x-circle class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['rejete'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.incident.statut_rejete') }}</div>
            </div>
        </div>
    </div>

    <!-- Filtre -->
    <form method="GET" action="{{ route('incidents.index') }}" class="rz-form-row" style="margin-bottom: 20px;">
        @if ($search)
            <input type="hidden" name="search" value="{{ $search }}">
        @endif
        <div class="rz-field" style="max-width: 250px;">
            <label class="rz-field__label">{{ __('messages.incident.statut') }}</label>
            <select name="statut" class="rz-field__input" onchange="this.form.submit()">
                <option value="">{{ __('messages.campagne.tous') }}</option>
                @foreach (\App\Enums\StatutIncident::cases() as $s)
                    <option value="{{ $s->value }}" @selected($statut === $s->value)>{{ __('messages.incident.statut_' . $s->value) }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <x-barre-recherche :route="route('incidents.index')" placeholder="Rechercher une campagne, un type ou une gravité..." />

    <!-- Tableau -->
    <x-carte>
        <x-tableau :entetes="[
            __('messages.incident.date'),
            __('messages.incident.type'),
            __('messages.incident.gravite'),
            __('messages.campagne.titre'),
            __('messages.incident.declarant'),
            __('messages.incident.statut'),
            '',
        ]">
            @forelse ($incidents as $incident)
                <tr>
                    <td>{{ $incident->date_incident?->format('d/m/Y') }}</td>
                    <td>{{ __('messages.incident.type_' . $incident->type->value) }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:4px;">
                            <span style="font-weight:700;">{{ $incident->gravite }}</span><span style="color:var(--rz-muted); font-size:12px;">/5</span>
                        </div>
                    </td>
                    <td>{{ $incident->campagne?->nom }}</td>
                    <td>{{ $incident->declarant?->nom }}</td>
                    <td>
                        <x-badge :statut="$incident->statut->value" :libelle="__('messages.incident.statut_' . $incident->statut->value)" />
                    </td>
                    <td>
                        @can('decider', $incident)
                            @if ($incident->statut->value === 'en_attente')
                                <form method="POST" action="{{ route('incidents.decider', $incident) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="valide">
                                    <button type="submit" class="rz-btn rz-btn--ghost" style="color:var(--rz-primary); border-color:var(--rz-primary);">Valider</button>
                                </form>
                                <form method="POST" action="{{ route('incidents.decider', $incident) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="rejete">
                                    <button type="submit" class="rz-btn rz-btn--ghost" style="color:#ef4444; border-color:#ef4444;">Rejeter</button>
                                </form>
                            @endif
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; padding: 32px;">{{ __('messages.incident.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $incidents->links() }}
    </x-carte>
@endsection
