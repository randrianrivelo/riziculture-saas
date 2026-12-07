@extends('layouts.app', ['title' => __('messages.campagne.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.campagne.titre') }}</h1>
        <p class="rz-page-subtitle">Gérez vos campagnes rizicoles</p>
    </div>

    <!-- Statistiques -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--blue">
                <x-lucide-calendar class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['total'] }}</div>
                <div class="rz-stat-card__label">Campagnes totales</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--green">
                <x-lucide-activity class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['actives'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.campagne.statut_active') }}</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                <x-lucide-check-circle class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['terminees'] }}</div>
                <div class="rz-stat-card__label">{{ __('messages.campagne.statut_terminee') }}</div>
            </div>
        </div>
    </div>

    <!-- Barre d'actions et recherche -->
    <div class="rz-toolbar" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('campagnes.index') }}" class="rz-form-row" style="flex: 1; margin: 0;">
            <div class="rz-field" style="max-width: 300px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une campagne..." class="rz-field__input">
            </div>
            <div class="rz-field" style="max-width: 200px;">
                <select name="statut" class="rz-field__input" onchange="this.form.submit()">
                    <option value="">{{ __('messages.campagne.tous') }}</option>
                    @foreach (\App\Enums\StatutCampagne::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('statut') === $s->value)>{{ __('messages.campagne.statut_' . $s->value) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rz-btn rz-btn--ghost" style="height: 42px;">Filtrer</button>
        </form>

        @can('create', \App\Models\Campagne::class)
            <x-bouton :href="route('campagnes.create')" type="primary" style="height: 42px;">
                <x-lucide-plus class="w-4 h-4" /> {{ __('messages.campagne.nouvelle') }}
            </x-bouton>
        @endcan
    </div>

    <!-- Tableau -->
    <x-carte>
        <x-tableau :entetes="[
            __('messages.campagne.nom'),
            __('messages.parcelle.titre'),
            __('messages.variete.titre'),
            __('messages.campagne.date_debut'),
            __('messages.campagne.statut'),
            '',
        ]">
            @forelse ($campagnes as $campagne)
                <tr>
                    <td><strong>{{ $campagne->nom }}</strong></td>
                    <td>{{ $campagne->parcelle?->code }}</td>
                    <td>{{ $campagne->variete?->nom }}</td>
                    <td>{{ $campagne->date_debut?->format('d/m/Y') }}</td>
                    <td>
                        <x-badge :statut="$campagne->statut->value" :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
                    </td>
                    <td style="text-align: right;">
                        <x-bouton :href="route('campagnes.show', $campagne)" type="ghost" style="padding: 6px 12px; font-size: 12px;">
                            {{ __('messages.parcelle.voir') }}
                        </x-bouton>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; padding: 32px;">{{ __('messages.campagne.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $campagnes->links() }}
    </x-carte>
@endsection