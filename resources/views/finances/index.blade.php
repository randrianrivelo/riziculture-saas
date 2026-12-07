@extends('layouts.app', ['title' => __('messages.finance.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.finance.titre') }}</h1>
        <p class="rz-page-subtitle">Suivi des dépenses et recettes</p>
    </div>

    <!-- Cartes de Statistiques -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--green">
                <x-lucide-trending-up class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ number_format((float) $recettes, 0, ',', ' ') }} Ar</div>
                <div class="rz-stat-card__label">{{ __('messages.finance.recettes') }}</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--red">
                <x-lucide-trending-down class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ number_format((float) $depenses, 0, ',', ' ') }} Ar</div>
                <div class="rz-stat-card__label">{{ __('messages.finance.depenses') }}</div>
            </div>
        </div>
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--blue">
                <x-lucide-wallet class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ number_format((float) $marge, 0, ',', ' ') }} Ar</div>
                <div class="rz-stat-card__label">{{ __('messages.finance.marge') }}</div>
            </div>
        </div>
    </div>

    <!-- Graphique -->
    <div class="rz-charts-grid">
        <div class="rz-glass-card">
            <h3 class="rz-glass-card__title">Répartition Dépenses / Recettes</h3>
            <div class="rz-chart-container" style="height: 250px;">
                <canvas id="chartFinance" 
                        data-recettes="{{ $recettes }}" 
                        data-depenses="{{ $depenses }}">
                </canvas>
            </div>
        </div>
    </div>

    <!-- Barre d'actions et recherche -->
    <div class="rz-toolbar" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('finances.index') }}" class="rz-form-row" style="flex: 1; margin: 0;">
            <div class="rz-field" style="max-width: 300px;">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher une catégorie..." class="rz-field__input">
            </div>
            <div class="rz-field" style="max-width: 200px;">
                <select name="type" class="rz-field__input" onchange="this.form.submit()">
                    <option value="">{{ __('messages.finance.tous') }}</option>
                    <option value="depense" @selected($type === 'depense')>{{ __('messages.finance.type_depense') }}</option>
                    <option value="recette" @selected($type === 'recette')>{{ __('messages.finance.type_recette') }}</option>
                </select>
            </div>
            <button type="submit" class="rz-btn rz-btn--ghost" style="height: 42px;"><x-lucide-search class="w-4 h-4" /> Filtrer</button>
        </form>

        @can('create', \App\Models\TransactionFinanciere::class)
            <x-bouton :href="route('finances.create')" type="primary" style="height: 42px;">
                <x-lucide-plus class="w-4 h-4" /> {{ __('messages.finance.nouvelle') }}
            </x-bouton>
        @endcan
    </div>

    <!-- Tableau -->
    <x-carte>
        <x-tableau :entetes="[
            __('messages.finance.date'),
            __('messages.finance.type'),
            __('messages.finance.categorie'),
            __('messages.finance.montant'),
            __('messages.finance.campagne'),
        ]">
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->date_operation?->format('d/m/Y') }}</td>
                    <td>
                        @if($transaction->type->value === 'recette')
                            <x-badge statut="actif" :libelle="__('messages.finance.type_recette')" />
                        @else
                            <x-badge statut="danger" :libelle="__('messages.finance.type_depense')" />
                        @endif
                    </td>
                    <td>{{ __('messages.finance.categorie_' . $transaction->categorie) }}</td>
                    <td><strong>{{ number_format((float) $transaction->montant, 0, ',', ' ') }} Ar</strong></td>
                    <td>{{ $transaction->campagne?->nom ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; padding: 32px;">{{ __('messages.finance.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $transactions->links() }}
    </x-carte>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartFinance');
            if (ctx) {
                const recettes = parseFloat(ctx.dataset.recettes) || 0;
                const depenses = parseFloat(ctx.dataset.depenses) || 0;

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Recettes', 'Dépenses'],
                        datasets: [{
                            data: [recettes, depenses],
                            backgroundColor: ['#2f6a49', '#ef4444'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            }
        });
    </script>
@endsection