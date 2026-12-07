@extends('layouts.app', ['title' => __('messages.parcelle.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.parcelle.titre') }}</h1>
        <p class="rz-page-subtitle">Gérez vos parcelles rizicoles</p>
    </div>

    <!-- Statistiques -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--blue"><x-lucide-map class="w-6 h-6" /></div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['total'] }}</div>
                <div class="rz-stat-card__label">Parcelles</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--green"><x-lucide-maximize class="w-6 h-6" /></div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['superficie'] }} <span style="font-size: 14px; font-weight: 400;">ha</span></div>
                <div class="rz-stat-card__label">Superficie totale</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange"><x-lucide-check-circle class="w-6 h-6" /></div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['actives'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.parcelle.etat_active') }}</div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="rz-toolbar" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('parcelles.index') }}" class="rz-form-row" style="flex: 1; margin: 0;">
            <div class="rz-field" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="{{ __('messages.parcelle.recherche') }}" class="rz-field__input">
            </div>
            <button type="submit" class="rz-btn rz-btn--ghost" style="height: 42px;"><x-lucide-search class="w-4 h-4" /> Chercher</button>
        </form>

        @can('create', \App\Models\Parcelle::class)
            <x-bouton :href="route('parcelles.create')" type="primary" style="height: 42px;">
                <x-lucide-plus class="w-4 h-4" /> {{ __('messages.parcelle.nouvelle') }}
            </x-bouton>
        @endcan
    </div>

    <!-- Tableau -->
    <x-carte>
        <x-tableau :entetes="[
            __('messages.parcelle.code'),
            __('messages.parcelle.nom'),
            __('messages.parcelle.superficie'),
            __('messages.parcelle.localisation'),
            __('messages.parcelle.etat'),
            '',
        ]">
            @forelse ($parcelles as $parcelle)
                <tr>
                    <td><strong>{{ $parcelle->code }}</strong></td>
                    <td>{{ $parcelle->nom }}</td>
                    <td>{{ $parcelle->superficie_ha }} ha</td>
                    <td>{{ $parcelle->localisation ?? '—' }}</td>
                    <td><x-badge :statut="$parcelle->etat->value" :libelle="__('messages.parcelle.etat_' . $parcelle->etat->value)" /></td>
                    <td style="text-align: right;">
                        <x-bouton :href="route('parcelles.show', $parcelle)" type="ghost" style="padding: 6px 12px; font-size: 12px;">{{ __('messages.parcelle.voir') }}</x-bouton>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; padding: 32px;">{{ __('messages.parcelle.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $parcelles->links() }}
    </x-carte>
@endsection