@extends('layouts.app', ['title' => __('messages.estimation.titre') . ' — ' . $campagne->nom])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.estimation.titre') }}</h1>
        <p class="rz-page-subtitle">{{ $campagne->nom }} — {{ $campagne->parcelle?->nom }}</p>
    </div>

    @if (auth()->user()->role?->value === 'responsable')
        <form method="POST" action="{{ route('estimations.recalculer', $campagne) }}" style="margin-bottom: 24px;">
            @csrf
            <button type="submit" class="rz-btn rz-btn--primary">
                <x-lucide-refresh-cw class="w-4 h-4" /> {{ __('messages.estimation.recalculer') }}
            </button>
        </form>
    @endif

    @if ($prediction)
        <!-- Résultat principal -->
        <div class="rz-glass-card" style="text-align: center; padding: 40px; margin-bottom: 24px;">
            <div style="font-size: 14px; color: var(--rz-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
                {{ __('messages.estimation.valeur') }}
            </div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 64px; font-weight: 700; color: var(--rz-primary); line-height: 1;">
                {{ number_format((float) $prediction->valeur, 0, ',', ' ') }} <span style="font-size: 24px; font-family: 'Inter';">kg</span>
            </div>
            
            <div style="display: flex; justify-content: center; gap: 32px; margin-top: 24px; font-size: 15px; color: var(--rz-text);">
                <div>
                    <span style="color: var(--rz-muted);">{{ __('messages.estimation.borne_basse') }} :</span> 
                    <strong>{{ number_format((float) $prediction->borne_basse, 0, ',', ' ') }} kg</strong>
                </div>
                <div>
                    <span style="color: var(--rz-muted);">{{ __('messages.estimation.borne_haute') }} :</span> 
                    <strong>{{ number_format((float) $prediction->borne_haute, 0, ',', ' ') }} kg</strong>
                </div>
            </div>

            <div style="margin-top: 24px;">
                @if ($prediction->metriques['fiable'] ?? false)
                    <span class="rz-badge rz-badge--success" style="padding: 6px 12px; font-size: 13px;">
                        <x-lucide-check-circle class="w-4 h-4" style="display:inline; margin-right:4px;" /> 
                        {{ __('messages.estimation.fiable') }}
                    </span>
                @else
                    <span class="rz-badge rz-badge--warning" style="padding: 6px 12px; font-size: 13px;">
                        <x-lucide-info class="w-4 h-4" style="display:inline; margin-right:4px;" /> 
                        {{ __('messages.estimation.indicatif', ['n' => \App\Services\EstimationService::SEUIL_N]) }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Graphique de décomposition -->
        <div class="rz-glass-card" style="margin-bottom: 24px;">
            <h3 class="rz-glass-card__title">Impact des facteurs sur le rendement</h3>
            <div class="rz-chart-container">
                <canvas id="chartFacteurs"></canvas>
            </div>
        </div>

        <!-- Détail des facteurs -->
        <div class="rz-glass-card">
            <h3 class="rz-glass-card__title">{{ __('messages.estimation.metriques') }}</h3>
            <div class="rz-stats-grid">
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--blue">
                        <x-lucide-droplets class="w-6 h-6" />
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $prediction->metriques['facteur_eau'] ?? '1.00' }}</div>
                        <div class="rz-stat-card__label">Facteur Eau (0-1)</div>
                    </div>
                </div>
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                        <x-lucide-alert-triangle class="w-6 h-6" />
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $prediction->metriques['facteur_incidents'] ?? '1.00' }}</div>
                        <div class="rz-stat-card__label">Facteur Incidents (0.5-1)</div>
                    </div>
                </div>
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--green">
                        <x-lucide-package class="w-6 h-6" />
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $prediction->metriques['facteur_intrants'] ?? '1.00' }}</div>
                        <div class="rz-stat-card__label">Facteur Engrais (1 ou 1.1)</div>
                    </div>
                </div>
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--purple">
                        <x-lucide-tractor class="w-6 h-6" />
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $prediction->metriques['facteur_activites'] ?? '1.00' }}</div>
                        <div class="rz-stat-card__label">Facteur Activités (1 à 1.2)</div>
                    </div>
                </div>
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--green">
                        <x-lucide-cloud-rain class="w-6 h-6" />
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $prediction->metriques['facteur_risque_meteo'] ?? '1.00' }}</div>
                        <div class="rz-stat-card__label">Risque Météo (0.7 à 1)</div>
                    </div>
                </div>
            </div>
            <p style="font-size: 13px; color: var(--rz-muted); margin-top: 16px;">
                * Le rendement final est calculé en multipliant la référence de la variété par tous ces facteurs.
                <br>* Météo : Basé sur les 7 derniers jours de pluie. Engrais : +10% si consommés. Activités : +5% par activité (max +20%).
            </p>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('chartFacteurs');
                if (ctx) {
                    const metriques = @json($prediction->metriques);
                    
                    const labels = ['Eau', 'Incidents', 'Engrais', 'Activités', 'Météo'];
                    const values = [
                        parseFloat(metriques.facteur_eau || 1) * 100,
                        parseFloat(metriques.facteur_incidents || 1) * 100,
                        parseFloat(metriques.facteur_intrants || 1) * 100,
                        parseFloat(metriques.facteur_activites || 1) * 100,
                        parseFloat(metriques.facteur_risque_meteo || 1) * 100,
                    ];

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Impact (%)',
                                data: values,
                                backgroundColor: [
                                    'rgba(3, 105, 161, 0.7)',
                                    'rgba(154, 52, 18, 0.7)',
                                    'rgba(22, 101, 52, 0.7)',
                                    'rgba(107, 33, 168, 0.7)',
                                    'rgba(47, 106, 73, 0.7)'
                                ],
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 150,
                                    ticks: { callback: function(value) { return value + '%'; } }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }
            });
        </script>
    @else
        <x-alerte type="info" :message="__('messages.estimation.aucune')" />
    @endif
@endsection