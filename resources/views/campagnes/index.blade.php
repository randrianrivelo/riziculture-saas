@extends('layouts.app', ['title' => __('messages.campagne.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.campagne.titre') }}</h1>
            @can('create', \App\Models\Campagne::class)
                <x-bouton :href="route('campagnes.create')" type="primary">
                    {{ __('messages.campagne.nouvelle') }}
                </x-bouton>
            @endcan
        </div>

        <form method="GET" action="{{ route('campagnes.index') }}" class="rz-form-row" style="margin-bottom:1rem">
            <div class="rz-field">
                <label class="rz-field__label" for="statut">{{ __('messages.campagne.statut') }}</label>
                <select name="statut" id="statut" class="rz-field__input">
                    <option value="">{{ __('messages.campagne.tous') }}</option>
                    @foreach (\App\Enums\StatutCampagne::cases() as $s)
                        <option value="{{ $s->value }}" @selected($statut === $s->value)>{{ $s->value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rz-field">
                <label class="rz-field__label" for="parcelle_id">{{ __('messages.parcelle.titre') }}</label>
                <select name="parcelle_id" id="parcelle_id" class="rz-field__input">
                    <option value="">{{ __('messages.campagne.toutes') }}</option>
                    @foreach ($parcelles as $p)
                        <option value="{{ $p->id }}" @selected((int) $parcelle === $p->id)>{{ $p->code }} — {{ $p->nom }}</option>
                    @endforeach
                </select>
            </div>
            <x-bouton type="ghost">{{ __('messages.parcelle.rechercher') }}</x-bouton>
        </form>

        <x-tableau :entetes="[
            __('messages.campagne.nom'),
            __('messages.parcelle.titre'),
            __('messages.variete.titre'),
            __('messages.campagne.date_debut'),
            __('messages.campagne.statut'),
            '',
        ]">
            @forelse ($campagnes as $campagne)
                <tr>
                    <td>{{ $campagne->nom }}</td>
                    <td>{{ $campagne->parcelle?->code }}</td>
                    <td>{{ $campagne->variete?->nom }}</td>
                    <td>{{ $campagne->date_debut?->format('d/m/Y') }}</td>
                    <td>
                        <x-badge :statut="$campagne->statut->value"
                                 :libelle="__('messages.campagne.statut_' . $campagne->statut->value)" />
                    </td>
                    <td>
                        <x-bouton :href="route('campagnes.show', $campagne)" type="ghost">
                            {{ __('messages.parcelle.voir') }}
                        </x-bouton>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">{{ __('messages.campagne.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $campagnes->links() }}
    </x-carte>
@endsection