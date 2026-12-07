@extends('layouts.demo', ['title' => 'Démonstration — ' . config('app.name')])

@section('content')
    <div class="rz-dashboard-header">
        <h1 class="rz-page-title">Tableau de bord (Démonstration)</h1>
        <p class="rz-page-subtitle">Aperçu de l'interface de gestion</p>
    </div>

    {{-- Bandeau démo --}}
    <div class="rz-alert rz-alert--warning" style="margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        <div>
            <strong>Mode Démonstration</strong> — Les données affichées sont fictives et servent uniquement à illustrer l'interface. Aucune donnée réelle n'est utilisée.
        </div>
    </div>

    <!-- Cartes statistiques -->
    <div class="rz-stats-grid">
        <div class="rz-stat-card rz-animate-on-scroll">
            <div class="rz-stat-card__icon rz-stat-card__icon--green">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['campagnes_actives'] }}</div>
                <div class="rz-stat-card__label">Campagnes actives</div>
            </div>
        </div>

        <div class="rz-stat-card rz-animate-on-scroll">
            <div class="rz-stat-card__icon rz-stat-card__icon--blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['eau_restante'] }} <span style="font-size: 14px; font-weight: 400;">m³</span></div>
                <div class="rz-stat-card__label">Eau restante</div>
            </div>
        </div>

        <div class="rz-stat-card rz-animate-on-scroll">
            <div class="rz-stat-card__icon rz-stat-card__icon--orange">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['total_recolte_kg'] }} <span style="font-size: 14px; font-weight: 400;">kg</span></div>
                <div class="rz-stat-card__label">Total récolté</div>
            </div>
        </div>

        <div class="rz-stat-card rz-animate-on-scroll">
            <div class="rz-stat-card__icon rz-stat-card__icon--purple">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="rz-stat-card__content">
                <div class="rz-stat-card__value">{{ $stats['marge'] }} <span style="font-size: 14px; font-weight: 400;">Ar</span></div>
                <div class="rz-stat-card__label">Marge financière</div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="rz-charts-grid">
        <div class="rz-glass-card rz-animate-on-scroll">
            <h3 class="rz-glass-card__title">Évolution des récoltes</h3>
            <div class="rz-chart-container">
                <canvas id="chartDemoRecoltes" 
                        data-labels="{{ json_encode($chartRecoltes['labels']) }}" 
                        data-values="{{ json_encode($chartRecoltes['values']) }}">
                </canvas>
            </div>
        </div>
        <div class="rz-glass-card rz-animate-on-scroll">
            <h3 class="rz-glass-card__title">Météo (exemple)</h3>
            <div class="rz-meteo-widget">
                <div class="rz-meteo-widget__icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                </div>
                <div class="rz-meteo-widget__info">
                    <div class="rz-meteo-widget__temp">28°C</div>
                    <div class="rz-meteo-widget__detail">Pluie : 2.5 mm</div>
                    <div class="rz-meteo-widget__source">Source : API</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières activités -->
    <div class="rz-glass-card rz-animate-on-scroll">
        <h3 class="rz-glass-card__title">Dernières activités (exemple)</h3>
        <div class="rz-timeline">
            @foreach ($activites as $activite)
                <div class="rz-timeline-item">
                    <div class="rz-timeline-dot {{ $activite['type'] === 'incident' ? 'rz-timeline-dot--danger' : 'rz-timeline-dot--success' }}"></div>
                    <div class="rz-timeline-content">
                        <div class="rz-timeline-header">
                            <span class="rz-timeline-date">{{ $activite['date']->format('d/m/Y') }}</span>
                            <span class="rz-timeline-badge">{{ $activite['type'] }}</span>
                        </div>
                        <div class="rz-timeline-text">{{ $activite['libelle'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartDemoRecoltes');
            if (ctx) {
                const labels = JSON.parse(ctx.dataset.labels);
                const values = JSON.parse(ctx.dataset.values);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                type: 'line',
                                label: 'Tendance',
                                data: values,
                                borderColor: '#2f6a49',
                                borderWidth: 3,
                                tension: 0.4,
                                pointBackgroundColor: '#2f6a49',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                fill: false,
                            },
                            {
                                type: 'bar',
                                label: 'Récoltes (kg)',
                                data: values,
                                backgroundColor: 'rgba(47, 106, 73, 0.2)',
                                borderRadius: 6,
                                barPercentage: 0.6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            // Animation au scroll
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