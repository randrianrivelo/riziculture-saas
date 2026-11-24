@extends('layouts.app', ['title' => __('messages.incident.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.incident.titre') }}</h1>
        </div>

        <form method="GET" action="{{ route('incidents.index') }}" class="rz-form-row" style="margin-bottom:1rem">
            <div class="rz-field">
                <label class="rz-field__label" for="statut">{{ __('messages.incident.statut') }}</label>
                <select name="statut" id="statut" class="rz-field__input">
                    <option value="">{{ __('messages.campagne.tous') }}</option>
                    @foreach (\App\Enums\StatutIncident::cases() as $s)
                        <option value="{{ $s->value }}" @selected($statut === $s->value)>
                            {{ __('messages.incident.statut_' . $s->value) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-bouton type="ghost">{{ __('messages.parcelle.rechercher') }}</x-bouton>
        </form>

        <x-tableau :entetes="[
            __('messages.incident.date'),
            __('messages.incident.type'),
            __('messages.incident.gravite'),
            __('messages.campagne.titre'),
            __('messages.incident.declarant'),
            __('messages.incident.statut'),
            '',
        ]">
            @forelse ($incidents as $incident)
                <tr>
                    <td>{{ $incident->date_incident?->format('d/m/Y') }}</td>
                    <td>{{ __('messages.incident.type_' . $incident->type->value) }}</td>
                    <td>{{ $incident->gravite }}/5</td>
                    <td>{{ $incident->campagne?->nom }}</td>
                    <td>{{ $incident->declarant?->nom }}</td>
                    <td>
                        <x-badge :statut="$incident->statut->value"
                                 :libelle="__('messages.incident.statut_' . $incident->statut->value)" />
                    </td>
                    <td>
                        @can('decider', $incident)
                            @if ($incident->statut->value === 'en_attente')
                                <form method="POST" action="{{ route('incidents.decider', $incident) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="valide">
                                    <x-bouton type="primary">{{ __('messages.incident.valider') }}</x-bouton>
                                </form>
                                <form method="POST" action="{{ route('incidents.decider', $incident) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="rejete">
                                    <x-bouton type="danger">{{ __('messages.incident.rejeter') }}</x-bouton>
                                </form>
                            @endif
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ __('messages.incident.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $incidents->links() }}
    </x-carte>
@endsection