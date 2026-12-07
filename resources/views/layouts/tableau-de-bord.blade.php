@extends('layouts.app', ['title' => __('messages.dashboard.titre')])

@section('content')
    <div class="rz-dashboard-header">
        <h1 class="rz-page-title">{{ __('messages.dashboard.titre') }}</h1>
        <p class="rz-page-subtitle">{{ __('messages.dashboard.bienvenue_responsable') }}</p>
    </div>

    @if (auth()->user()->role?->value === 'administrateur')
        <x-carte :titre="__('messages.dashboard.bienvenue_admin')">
            <p>{{ __('messages.dashboard.admin_description') }}</p>
            <div class="rz-actions" style="margin-top: 1rem;">
                <x-bouton :href="route('admin.supervision.index')" type="primary">Supervision</x-bouton>
                <x-bouton :href="route('admin.exploitations.index')" type="ghost">Exploitations</x-bouton>
                <x-bouton :href="route('admin.users.index')" type="ghost">Utilisateurs</x-bouton>
            </div>
        </x-carte>
    @else
        <!-- Cartes statistiques (Glassmorphism) -->
        <div class="rz-stats-grid">
            <div class="rz-stat-card rz-animate-on-scroll">
                <div class="rz-stat-card__icon rz-stat-card__icon--green">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['campagnes_actives'] }}</div>
                    <div class="rz-stat-card__label">{{ __('messages.dashboard.campagnes_actives') }}</div>
                </div>
            </div>

            <div class="rz-stat-card rz-animate-on-scroll">
                <div class="rz-stat-card__icon rz-stat-card__icon--blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                </div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['eau_restante'] }} <span style="font-size: 14px; font-weight: 400;">m³</span></div>
                    <div class="rz-stat-card__label">{{ __('messages.campagne.eau_restante') }}</div>
                </div>
            </div>

            <div class="rz-stat-card rz-animate-on-scroll">
                <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="rz-stat-card__content">
                    <div class="rz-stat-card__value">{{ $stats['total_recolte_kg'] }} <span style="font-size: 14px; font-weight: 400;">kg</span></div>
                    <div class="rz-stat-card__label">{{ __('messages.dashboard.recolte_totale') }}</div>
                </div>
            </div>

            @if (auth()->user()->role?->value === 'responsable')
                <div class="rz-stat-card rz-animate-on-scroll">
                    <div class="rz-stat-card__icon rz-stat-card__icon--purple">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div class="rz-stat-card__content">
                        <div class="rz-stat-card__value">{{ $stats['marge'] }} <span style="font-size: 14px; font-weight: 400;">Ar</span></div>
                        <div class="rz-stat-card__label">{{ __('messages.dashboard.marge') }}</div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Graphiques -->
        <div class="rz-charts-grid">
            <!-- Graphique Récoltes -->
            <div class="rz-glass-card rz-animate-on-scroll">
                <h3 class="rz-glass-card__title">Évolution des récoltes (kg)</h3>
                <div class="rz-chart-container">
                    <canvas id="chartRecoltes" 
                            data-labels="{{ json_encode($chartRecoltes['labels']) }}" 
                            data-values="{{ json_encode($chartRecoltes['values']) }}">
                    </canvas>
                </div>
            </div>

            <!-- Météo et Alertes -->
            <div class="rz-glass-card rz-animate-on-scroll">
                <h3 class="rz-glass-card__title">{{ __('messages.dashboard.meteo') }}</h3>
                @if ($meteo)
                    <div class="rz-meteo-widget">
                        <div class="rz-meteo-widget__icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                        </div>
                        <div class="rz-meteo-widget__info">
                            <div class="rz-meteo-widget__temp">{{ $meteo->temperature_moy }}°C</div>
                            <div class="rz-meteo-widget__detail">Pluie : {{ $meteo->pluie_mm }} mm</div>
                            <div class="rz-meteo-widget__source">
                                {{ $meteo->source->value === 'api' ? 'Source : API' : 'Données de démonstration' }}
                            </div>
                        </div>
                    </div>
                @else
                    <p>{{ __('messages.dashboard.aucune_alerte') }}</p>
                @endif
            </div>
        </div>

        <!-- Dernières activités -->
        <div class="rz-glass-card rz-animate-on-scroll" style="margin-top: 24px;">
            <h3 class="rz-glass-card__title">{{ __('messages.dashboard.dernieres_activites') }}</h3>
            <ul class="rz-activity-list">
                @forelse ($stats['dernieres_activites'] as $activite)
                    <li class="rz-activity-item">
                        <span class="rz-activity-date">{{ $activite['date']?->format('d/m/Y') }}</span>
                        <span class="rz-activity-badge">{{ $activite['type'] }}</span>
                        <span class="rz-activity-text">{{ $activite['libelle'] }}</span>
                    </li>
                @empty
                    <li>{{ __('messages.dashboard.aucune_activite') }}</li>
                @endforelse
            </ul>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Graphique des récoltes
            const ctx = document.getElementById('chartRecoltes');
            if (ctx) {
                const labels = JSON.parse(ctx.dataset.labels);
                const values = JSON.parse(ctx.dataset.values);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Récoltes (kg)',
                            data: values,
                            borderColor: '#2f6a49',
                            backgroundColor: 'rgba(47, 106, 73, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#2f6a49',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(0,0,0,0.05)' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // 2. Animation d'apparition au scroll (Intersection Observer)
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('rz-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.rz-animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
@endsection