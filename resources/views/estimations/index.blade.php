@extends('layouts.app', ['title' => __('messages.estimation.titre')])

@section('content')
    <div class="rz-dashboard-header" style="margin-bottom: 24px;">
        <h1 class="rz-page-title">{{ __('messages.estimation.titre') }}</h1>
        <p class="rz-page-subtitle">Sélectionnez une campagne pour voir ou recalculer son estimation de rendement.</p>
    </div>

    <div class="rz-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        @forelse ($campagnes as $campagne)
            @php $prediction = $predictions[$campagne->id] ?? null; @endphp
            <div class="rz-stat-card" style="flex-direction: column; align-items: stretch; padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                    <div>
                        <div style="font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 600; color: var(--rz-heading);">
                            {{ $campagne->nom }}
                        </div>
                        <div style="font-size: 13px; color: var(--rz-muted);">
                            {{ $campagne->parcelle?->code }} — {{ $campagne->variete?->nom }}
                        </div>
                    </div>
                    <x-badge :statut="$campagne->statut->value" :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
                </div>

                @if ($prediction)
                    <div style="background: var(--rz-bg); padding: 16px; border-radius: 12px; margin-bottom: 16px; text-align: center;">
                        <div style="font-size: 12px; color: var(--rz-muted); text-transform: uppercase; margin-bottom: 4px;">Estimation</div>
                        <div style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 700; color: var(--rz-primary); line-height: 1;">
                            {{ number_format((float) $prediction->valeur, 0, ',', ' ') }} <span style="font-size: 14px; font-family: 'Inter';">kg</span>
                        </div>
                        <div style="font-size: 12px; color: var(--rz-muted); margin-top: 4px;">
                            {{ number_format((float) $prediction->borne_basse, 0, ',', ' ') }} — {{ number_format((float) $prediction->borne_haute, 0, ',', ' ') }} kg
                        </div>
                    </div>
                @else
                    <div style="background: var(--rz-bg); padding: 16px; border-radius: 12px; margin-bottom: 16px; text-align: center; color: var(--rz-muted);">
                        <div style="font-size: 13px;">Aucune estimation calculée.</div>
                    </div>
                @endif

                <a href="{{ route('estimations.show', $campagne) }}" class="rz-btn rz-btn--primary" style="width: 100%; justify-content: center;">
                    <x-lucide-trending-up class="w-4 h-4" />
                    Voir / Recalculer
                </a>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--rz-muted);">
                Aucune campagne disponible pour le moment.
            </div>
        @endforelse
    </div>

    <div style="margin-top: 24px;">
        {{ $campagnes->links() }}
    </div>
@endsection