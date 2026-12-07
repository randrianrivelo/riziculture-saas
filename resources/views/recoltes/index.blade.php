@extends('layouts.app', ['title' => __('messages.recolte.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.recolte.titre') }}</h1>
        <p class="rz-page-subtitle">Suivi des quantités récoltées</p>
    </div>

    <!-- Carte statistique -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                <x-lucide-tractor class="w-6 h-6" />
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ number_format((float) $total, 0, ',', ' ') }} <span style="font-size: 14px; font-weight: 400;">kg</span></div>
                <div class="rz-stat-card__label">{{ __('messages.recolte.total') }}</div>
            </div>
        </div>
    </div>

    <!-- Graphique -->
    @if (count($chartLabels) > 0)
        <div class="rz-glass-card" style="margin-bottom: 24px;">
            <h3 class="rz-glass-card__title">Top 5 des campagnes (kg)</h3>
            <div class="rz-chart-container">
                <canvas id="chartRecoltes" data-labels="{{ json_encode($chartLabels) }}" data-values="{{ json_encode($chartValues) }}"></canvas>
            </div>
        </div>
    @endif

    <!-- Tableau -->
    <x-carte>
        <x-barre-recherche :route="route('recoltes.index')" placeholder="Rechercher une campagne ou une date (AAAA-MM-JJ)..." />

        <x-tableau :entetes="[
            __('messages.recolte.date'),
            __('messages.campagne.titre'),
            __('messages.recolte.quantite'),
            __('messages.recolte.qualite'),
        ]">
            @forelse ($recoltes as $recolte)
                <tr>
                    <td>{{ $recolte->date_recolte?->format('d/m/Y') }}</td>
                    <td>{{ $recolte->campagne?->nom }}</td>
                    <td><strong>{{ number_format((float) $recolte->quantite_kg, 0, ',', ' ') }} kg</strong></td>
                    <td>
                        @if($recolte->qualite)
                            <x-badge statut="neutre" :libelle="$recolte->qualite" />
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align: center; padding: 32px;">{{ __('messages.recolte.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $recoltes->links() }}
    </x-carte>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartRecoltes');
            if (ctx) {
                const labels = JSON.parse(ctx.dataset.labels);
                const values = JSON.parse(ctx.dataset.values);
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Récoltes (kg)',
                            data: values,
                            backgroundColor: 'rgba(47, 106, 73, 0.7)',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }
        });
    </script>
@endsection
