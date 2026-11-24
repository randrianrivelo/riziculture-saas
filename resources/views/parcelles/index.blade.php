@extends('layouts.app', ['title' => __('messages.parcelle.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.parcelle.titre') }}</h1>
            @can('create', \App\Models\Parcelle::class)
                <x-bouton :href="route('parcelles.create')" type="primary">
                    {{ __('messages.parcelle.nouvelle') }}
                </x-bouton>
            @endcan
        </div>

        <form method="GET" action="{{ route('parcelles.index') }}" class="rz-form-row" style="margin-bottom:1rem">
            <input type="text" name="q" value="{{ $recherche }}"
                   placeholder="{{ __('messages.parcelle.recherche') }}"
                   class="rz-field__input">
            <x-bouton type="ghost">{{ __('messages.parcelle.rechercher') }}</x-bouton>
        </form>

        <x-tableau :entetes="[
            __('messages.parcelle.code'),
            __('messages.parcelle.nom'),
            __('messages.parcelle.superficie'),
            __('messages.parcelle.localisation'),
            __('messages.parcelle.etat'),
            '',
        ]">
            @forelse ($parcelles as $parcelle)
                <tr>
                    <td>{{ $parcelle->code }}</td>
                    <td>{{ $parcelle->nom }}</td>
                    <td>{{ $parcelle->superficie_ha }} ha</td>
                    <td>{{ $parcelle->localisation ?? '—' }}</td>
                    <td>
                        <x-badge :statut="$parcelle->etat->value"
                                 :libelle="__('messages.parcelle.etat_' . $parcelle->etat->value)" />
                    </td>
                    <td>
                        <x-bouton :href="route('parcelles.show', $parcelle)" type="ghost">
                            {{ __('messages.parcelle.voir') }}
                        </x-bouton>
                        @can('update', $parcelle)
                            <x-bouton :href="route('parcelles.edit', $parcelle)" type="ghost">
                                {{ __('messages.admin.modifier') }}
                            </x-bouton>
                            <form method="POST" action="{{ route('parcelles.etat', $parcelle) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <x-bouton type="ghost">
                                    {{ $parcelle->etat->value === 'active' ? __('messages.admin.desactiver') : __('messages.admin.activer') }}
                                </x-bouton>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">{{ __('messages.parcelle.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $parcelles->links() }}
    </x-carte>
@endsection