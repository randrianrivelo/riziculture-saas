@extends('layouts.app', ['title' => __('messages.intrant.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.intrant.titre') }}</h1>
        <p class="rz-page-subtitle">Gérez vos stocks d'intrants</p>
    </div>

    <!-- Stats -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--blue"><x-lucide-package class="w-6 h-6" /></div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['total'] }}</div>
                <div class="rz-stat-card__label">Intrants enregistrés</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange"><x-lucide-alert-triangle class="w-6 h-6" /></div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['critiques'] }}</div>
                <div class="rz-stat-card__label">Stocks critiques</div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="rz-toolbar" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('intrants.index') }}" class="rz-form-row" style="flex: 1; margin: 0;">
            <div class="rz-field" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher un intrant..." class="rz-field__input">
            </div>
            <button type="submit" class="rz-btn rz-btn--ghost" style="height: 42px;"><x-lucide-search class="w-4 h-4" /> Chercher</button>
        </form>

        @can('create', \App\Models\Intrant::class)
            <x-bouton :href="route('intrants.create')" type="primary" style="height: 42px;">
                <x-lucide-plus class="w-4 h-4" /> {{ __('messages.intrant.nouveau') }}
            </x-bouton>
        @endcan
    </div>

    <!-- Tableau -->
    <x-carte>
        <x-tableau :entetes="[
            __('messages.intrant.nom'),
            __('messages.intrant.type'),
            __('messages.intrant.stock_actuel'),
            __('messages.intrant.seuil_critique'),
            '',
        ]">
            @forelse ($intrants as $intrant)
                <tr>
                    <td><strong>{{ $intrant->nom }}</strong></td>
                    <td>{{ __('messages.intrant.type_' . $intrant->type->value) }}</td>
                    <td>
                        @if (bccomp((string) $intrant->stock_actuel, (string) $intrant->seuil_critique, 3) <= 0)
                            <x-badge statut="danger" :libelle="$intrant->stock_actuel . ' ' . $intrant->unite" />
                        @else
                            {{ $intrant->stock_actuel }} {{ $intrant->unite }}
                        @endif
                    </td>
                    <td>{{ $intrant->seuil_critique }} {{ $intrant->unite }}</td>
                    <td style="text-align: right;">
                        <x-bouton :href="route('intrants.show', $intrant)" type="ghost" style="padding: 6px 12px; font-size: 12px;">{{ __('messages.intrant.voir') }}</x-bouton>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; padding: 32px;">{{ __('messages.intrant.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $intrants->links() }}
    </x-carte>
@endsection