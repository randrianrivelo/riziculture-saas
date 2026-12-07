@extends('layouts.app', ['title' => __('messages.dashboard.titre')])

@section('content')
    <div class="rz-dashboard-header">
        <h1 class="rz-page-title">{{ __('messages.dashboard.titre') }}</h1>
        <p class="rz-page-subtitle">{{ auth()->user()->role?->value === 'administrateur' ? 'Vue globale de la plateforme' : __('messages.dashboard.bienvenue_responsable') }}</p>
    </div>

    @if (auth()->user()->role?->value === 'administrateur')
        <!-- ================= DASHBOARD ADMIN ================= -->
        <div class="rz-stats-grid">
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--blue"><x-lucide-users class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $statsAdmin['utilisateurs'] }}</div>
                    <div class="rz-stat-card__label">Utilisateurs</div>
                </div>
            </div>
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--green"><x-lucide-building-2 class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $statsAdmin['exploitations'] }}</div>
                    <div class="rz-stat-card__label">Exploitations</div>
                </div>
            </div>
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--orange"><x-lucide-log-in class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $statsAdmin['connexions'] }}</div>
                    <div class="rz-stat-card__label">Connexions</div>
                </div>
            </div>
        </div>

        <div class="rz-charts-grid">
            <!-- Graphique Connexions -->
            <div class="rz-glass-card">
                <h3 class="rz-glass-card__title">Connexions (7 derniers jours)</h3>
                <div class="rz-chart-container">
                    <canvas id="chartConnexions" data-labels="{{ json_encode($chartLabels) }}" data-values="{{ json_encode($chartValues) }}"></canvas>
                </div>
            </div>
            <!-- Record de récolte -->
            <div class="rz-glass-card">
                <h3 class="rz-glass-card__title">Record de récolte</h3>
                @if($meilleureRecolte)
                    <div style="text-align: center; padding: 20px 0;">
                        <x-lucide-trophy class="w-16 h-16" style="color: #f59e0b; margin: 0 auto 16px;" />
                        <div style="font-size: 32px; font-family: 'Cormorant Garamond', serif; font-weight: 700; color: var(--rz-primary);">
                            {{ number_format((float) $meilleureRecolte->quantite_kg, 0, ',', ' ') }} kg
                        </div>
                        <div style="font-size: 14px; color: var(--rz-muted); margin-top: 4px;">
                            {{ $meilleureRecolte->campagne?->nom }}
                        </div>
                        <div style="font-size: 12px; color: var(--rz-muted);">
                            {{ $meilleureRecolte->campagne?->exploitation?->nom }}
                        </div>
                    </div>
                @else
                    <p style="color: var(--rz-muted); text-align: center; padding: 20px;">Aucune récolte enregistrée.</p>
                @endif
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('chartConnexions');
                if (ctx) {
                    const labels = JSON.parse(ctx.dataset.labels);
                    const values = JSON.parse(ctx.dataset.values);
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Connexions',
                                data: values,
                                borderColor: '#0369a1',
                                backgroundColor: 'rgba(3, 105, 161, 0.1)',
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#0369a1',
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                        }
                    });
                }
            });
        </script>
    @else
        <!-- ================= DASHBOARD RESPONSABLE / TECHNICIEN ================= -->
        
        {{-- Widget Météo --}}
        <x-widget-meteo :meteo="$meteo" />

        <!-- Stats -->
        <div class="rz-stats-grid">
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--green"><x-lucide-calendar class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['campagnes_actives'] }}</div>
                    <div class="rz-stat-card__label">{{ __('messages.dashboard.campagnes_actives') }}</div>
                </div>
            </div>
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--blue"><x-lucide-droplets class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['eau_restante'] }} <span style="font-size: 14px; font-weight: 400;">m³</span></div>
                    <div class="rz-stat-card__label">{{ __('messages.campagne.eau_restante') }}</div>
                </div>
            </div>
            <div class="rz-stat-card">
                <div class="rz-stat-card__icon rz-stat-card__icon--orange"><x-lucide-wheat class="w-6 h-6" /></div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['total_recolte_kg'] }} <span style="font-size: 14px; font-weight: 400;">kg</span></div>
                    <div class="rz-stat-card__label">{{ __('messages.dashboard.recolte_totale') }}</div>
                </div>
            </div>
            @if (auth()->user()->role?->value === 'responsable')
                <div class="rz-stat-card">
                    <div class="rz-stat-card__icon rz-stat-card__icon--purple"><x-lucide-wallet class="w-6 h-6" /></div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $stats['marge'] }} <span style="font-size: 14px; font-weight: 400;">Ar</span></div>
                        <div class="rz-stat-card__label">{{ __('messages.dashboard.marge') }}</div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Graphiques et Alertes -->
        <div class="rz-charts-grid">
            <div class="rz-glass-card">
                <h3 class="rz-glass-card__title">{{ __('messages.dashboard.evolution_recoltes') }}</h3>
                <div class="rz-chart-container">
                    <canvas id="chartRecoltes" data-labels="{{ json_encode($chartRecoltes['labels']) }}" data-values="{{ json_encode($chartRecoltes['values']) }}"></canvas>
                </div>
            </div>
            <div class="rz-glass-card">
                <h3 class="rz-glass-card__title">Alertes Stock</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    @forelse($stats['alertes_stock'] as $alerte)
                        <li style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--rz-border);">
                            <span style="font-weight: 500;">{{ $alerte->nom }}</span>
                            <x-badge statut="danger" :libelle="$alerte->stock_actuel . ' ' . $alerte->unite" />
                        </li>
                    @empty
                        <li style="color: var(--rz-muted); text-align: center; padding: 20px 0;">{{ __('messages.dashboard.aucune_alerte') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>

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
                                type: 'line', label: 'Tendance', data: values,
                                borderColor: '#2f6a49', borderWidth: 3, tension: 0.4, pointBackgroundColor: '#2f6a49', fill: false,
                            }, {
                                type: 'bar', label: 'Récoltes', data: values,
                                backgroundColor: 'rgba(47, 106, 73, 0.2)', borderRadius: 6,
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
                    });
                }
            });
        </script>
    @endif
@endsection