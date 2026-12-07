@extends('layouts.app', ['title' => $campagne->nom])

@section('content')
    <div class="rz-dashboard-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
        <div>
            <h1 class="rz-page-title">{{ $campagne->nom }}</h1>
            <p class="rz-page-subtitle">{{ $campagne->parcelle?->nom }} — {{ $campagne->variete?->nom }}</p>
        </div>
        <x-badge :statut="$campagne->statut->value" :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
    </div>

    {{-- ALERTE DE RÉCOLTE --}}
    @if ($estPretPourRecolte)
        <div class="rz-alert rz-alert--warning" style="margin-bottom: 24px; display: flex; align-items: center; gap: 12px; border-left: 4px solid #f59e0b;">
            <x-lucide-alert-triangle class="w-6 h-6" style="color: #f59e0b;" />
            <div>
                <strong>Semaine de récolte !</strong><br>
                {{ $alerteRecolte }}
            </div>
        </div>
    @endif

    <div class="rz-charts-grid">
        <!-- Infos générales -->
        <div class="rz-glass-card">
            <h3 class="rz-glass-card__title">Informations</h3>
            <dl class="rz-dl">
                <dt>Date de début</dt>
                <dd>{{ $campagne->date_debut?->format('d/m/Y') }}</dd>
                <dt>Date de fin prévue</dt>
                <dd>{{ $campagne->date_fin_prevue?->format('d/m/Y') }}</dd>
                @if($campagne->date_fin_reelle)
                    <dt>Date de clôture</dt>
                    <dd>{{ $campagne->date_fin_reelle?->format('d/m/Y') }}</dd>
                @endif
            </dl>
            <div style="margin-top: 20px; display: flex; gap: 8px;">
                <x-bouton :href="route('estimations.show', $campagne)" type="primary" style="flex:1; justify-content:center;">
                    <x-lucide-trending-up class="w-4 h-4" /> Voir l'estimation
                </x-bouton>
                @if ($campagne->statut->value === 'active' && auth()->user()->role?->value === 'responsable')
                    <form method="POST" action="{{ route('campagnes.cloturer', $campagne) }}" style="flex:1;">
                        @csrf @method('PATCH')
                        <button type="submit" class="rz-btn rz-btn--danger" style="width:100%; justify-content:center;" onclick="return confirm('Clôturer cette campagne ?')">
                            <x-lucide-check-square class="w-4 h-4" /> Clôturer
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Gestion de l'eau -->
        <div class="rz-glass-card">
            <h3 class="rz-glass-card__title">Budget d'eau</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
                <span>Utilisée : <strong>{{ $eauUtilisee }} m³</strong></span>
                <span>Restante : <strong>{{ $eauRestante }} m³</strong></span>
            </div>
            <div class="rz-progress" style="height: 12px; border-radius: 6px; background: var(--rz-mist);">
                <div class="rz-progress__bar" style="width: {{ $pourcentage }}%; height: 100%; border-radius: 6px; background: {{ $pourcentage > 90 ? '#ef4444' : ($pourcentage > 70 ? '#f59e0b' : 'var(--rz-primary)') }};"></div>
            </div>
            <p style="text-align: right; font-size: 12px; color: var(--rz-muted); margin-top: 4px;">{{ $pourcentage }}% du budget</p>
        </div>
    </div>

    <!-- Formulaires d'action (Irrigation, Incident, Récolte) -->
    @if ($campagne->statut->value === 'active')
        <div class="rz-stats-grid" style="grid-template-columns: 1fr; margin-bottom: 24px;">
            @if (in_array(auth()->user()->role?->value, ['responsable', 'technicien'], true))
                <!-- Irrigation -->
                <x-carte :titre="__('messages.irrigation.nouvelle')">
                    <form method="POST" action="{{ route('campagnes.irrigations.store', $campagne) }}" class="rz-form-row">
                        @csrf
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.irrigation.volume') }}</label>
                            <input type="number" step="0.01" name="volume_m3" class="rz-field__input" required>
                        </div>
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.irrigation.date') }}</label>
                            <input type="date" name="date_irrigation" class="rz-field__input" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="rz-btn rz-btn--primary" style="height: 42px;">Enregistrer</button>
                    </form>
                </x-carte>
            @endif

            @if (auth()->user()->role?->value === 'technicien')
                <!-- Incident -->
                <x-carte :titre="__('messages.incident.nouveau')">
                    <form method="POST" action="{{ route('campagnes.incidents.store', $campagne) }}" class="rz-form-row">
                        @csrf
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.incident.type') }}</label>
                            <select name="type" class="rz-field__input" required>
                                <option value="cyclone">{{ __('messages.incident.type_cyclone') }}</option>
                                <option value="pyriculariose">{{ __('messages.incident.type_pyriculariose') }}</option>
                                <option value="autre">{{ __('messages.incident.type_autre') }}</option>
                            </select>
                        </div>
                        <div class="rz-field" style="max-width: 100px;">
                            <label class="rz-field__label">{{ __('messages.incident.gravite') }}</label>
                            <input type="number" name="gravite" min="1" max="5" value="1" class="rz-field__input" required>
                        </div>
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.incident.description') }}</label>
                            <input type="text" name="description" class="rz-field__input" required>
                        </div>
                        <input type="hidden" name="date_incident" value="{{ date('Y-m-d') }}">
                        <button type="submit" class="rz-btn rz-btn--danger" style="height: 42px;">Déclarer</button>
                    </form>
                </x-carte>
            @endif

            @if (in_array(auth()->user()->role?->value, ['responsable', 'technicien'], true))
                <!-- Récolte -->
                <x-carte :titre="__('messages.recolte.enregistrer')">
                    <form method="POST" action="{{ route('campagnes.recoltes.store', $campagne) }}" class="rz-form-row">
                        @csrf
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.recolte.quantite') }}</label>
                            <input type="number" step="0.01" name="quantite_kg" class="rz-field__input" required>
                        </div>
                        <div class="rz-field">
                            <label class="rz-field__label">{{ __('messages.recolte.date') }}</label>
                            <input type="date" name="date_recolte" class="rz-field__input" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="rz-btn rz-btn--primary" style="height: 42px;">Enregistrer</button>
                    </form>
                </x-carte>
            @endif
        </div>
    @endif

    <!-- Historique des irrigations -->
    <x-carte :titre="__('messages.irrigation.historique')">
        <x-tableau :entetes="[__('messages.irrigation.date'), __('messages.irrigation.volume'), __('messages.irrigation.observation')]">
            @forelse ($campagne->irrigations()->orderByDesc('date_irrigation')->get() as $irrigation)
                <tr>
                    <td>{{ $irrigation->date_irrigation?->format('d/m/Y') }}</td>
                    <td>{{ $irrigation->volume_m3 }} m³</td>
                    <td>{{ $irrigation->observation ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align:center; padding: 20px;">{{ __('messages.irrigation.aucune') }}</td></tr>
            @endforelse
        </x-tableau>
    </x-carte>
@endsection