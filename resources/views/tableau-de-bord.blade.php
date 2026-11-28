@extends('layouts.app', ['title' => __('messages.dashboard.titre')])

@section('content')
    <h1>{{ __('messages.dashboard.titre') }}</h1>

    @if (auth()->user()->role?->value === 'administrateur')
        {{-- ===== Tableau de bord ADMINISTRATEUR ===== --}}
        <x-carte :titre="__('messages.dashboard.bienvenue_admin')">
            <p>{{ __('messages.dashboard.admin_description') }}</p>
            <div class="rz-actions">
                <x-bouton :href="route('admin.supervision.index')" type="primary">
                    {{ __('messages.supervision.titre') }}
                </x-bouton>
                <x-bouton :href="route('admin.exploitations.index')" type="ghost">
                    {{ __('messages.admin.exploitations') }}
                </x-bouton>
                <x-bouton :href="route('admin.users.index')" type="ghost">
                    {{ __('messages.admin.utilisateurs') }}
                </x-bouton>
                <x-bouton :href="route('admin.varietes.index')" type="ghost">
                    {{ __('messages.variete.titre') }}
                </x-bouton>
            </div>
        </x-carte>

    @else
        {{-- ===== Tableau de bord RESPONSABLE / TECHNICIEN ===== --}}

        {{-- Cartes statistiques --}}
        <div class="rz-stats-grid">
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['campagnes_actives'] }}</div>
                <div class="rz-stat__label">{{ __('messages.dashboard.campagnes_actives') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['total_recolte_kg'] }} kg</div>
                <div class="rz-stat__label">{{ __('messages.dashboard.recolte_totale') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['eau_restante'] }} m³</div>
                <div class="rz-stat__label">{{ __('messages.campagne.eau_restante') }}</div>
            </div>
            @if (auth()->user()->role?->value === 'responsable')
                <div class="rz-stat">
                    <div class="rz-stat__valeur">{{ $stats['marge'] }}</div>
                    <div class="rz-stat__label">{{ __('messages.dashboard.marge') }}</div>
                </div>
            @endif
        </div>

        {{-- Météo + Alertes stock --}}
        <div class="rz-form-row" style="margin-bottom: 1rem">
            @if ($meteo)
                <x-carte :titre="__('messages.dashboard.meteo')" style="flex: 1">
                    <div class="rz-meteo">
                        <div>
                            <div class="rz-meteo__temp">{{ $meteo->temperature_moy }}°C</div>
                            <div>{{ __('messages.dashboard.pluie') }} : {{ $meteo->pluie_mm }} mm</div>
                            <div class="rz-meteo__source">
                                {{ $meteo->source->value === 'api' ? __('messages.dashboard.source_api') : __('messages.dashboard.source_secours') }}
                            </div>
                        </div>
                    </div>
                </x-carte>
            @endif

            <x-carte :titre="__('messages.dashboard.alertes_stock')" style="flex: 1">
                @forelse ($stats['alertes_stock'] as $alerte)
                    <p>
                        <x-badge statut="danger" :libelle="$alerte->nom" />
                        {{ $alerte->stock_actuel }} {{ $alerte->unite }}
                        ({{ __('messages.intrant.seuil_critique') }} : {{ $alerte->seuil_critique }})
                    </p>
                @empty
                    <p>{{ __('messages.dashboard.aucune_alerte') }}</p>
                @endforelse
            </x-carte>
        </div>

        {{-- Incidents en attente --}}
        @if ($stats['incidents_en_attente'] > 0)
            <x-alerte type="warning"
                :message="$stats['incidents_en_attente'] . ' ' . __('messages.dashboard.incidents_en_attente')" />
        @endif

        {{-- Dernières activités --}}
        <x-carte :titre="__('messages.dashboard.dernieres_activites')">
            @if (count($stats['dernieres_activites']) > 0)
                <ul class="rz-activites">
                    @foreach ($stats['dernieres_activites'] as $activite)
                        <li>
                            <span class="rz-activite__date">{{ $activite['date']?->format('d/m/Y') }}</span>
                            <span class="rz-activite__type rz-badge rz-badge--neutre">{{ $activite['type'] }}</span>
                            {{ $activite['libelle'] }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p>{{ __('messages.dashboard.aucune_activite') }}</p>
            @endif
        </x-carte>

        {{-- Accès rapides --}}
        <x-carte :titre="__('messages.dashboard.acces_rapides')">
            <div class="rz-actions">
                @if (auth()->user()->role?->value === 'responsable')
                    <x-bouton :href="route('responsable.techniciens.index')" type="primary">
                        {{ __('messages.technicien.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('finances.index')" type="ghost">
                        {{ __('messages.finance.titre') }}
                    </x-bouton>
                @endif
                <x-bouton :href="route('parcelles.index')" type="ghost">
                    {{ __('messages.parcelle.titre') }}
                </x-bouton>
                <x-bouton :href="route('campagnes.index')" type="ghost">
                    {{ __('messages.campagne.titre') }}
                </x-bouton>
                <x-bouton :href="route('incidents.index')" type="ghost">
                    {{ __('messages.incident.titre') }}
                </x-bouton>
                <x-bouton :href="route('intrants.index')" type="ghost">
                    {{ __('messages.intrant.titre') }}
                </x-bouton>
                <x-bouton :href="route('recoltes.index')" type="ghost">
                    {{ __('messages.recolte.titre') }}
                </x-bouton>
            </div>
        </x-carte>
    @endif
@endsection