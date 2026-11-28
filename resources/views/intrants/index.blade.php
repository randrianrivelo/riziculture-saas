@extends('layouts.app', ['title' => __('messages.intrant.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.intrant.titre') }}</h1>
            @can('create', \App\Models\Intrant::class)
                <x-bouton :href="route('intrants.create')" type="primary">
                    {{ __('messages.intrant.nouveau') }}
                </x-bouton>
            @endcan
        </div>

        <x-tableau :entetes="[
            __('messages.intrant.nom'),
            __('messages.intrant.type'),
            __('messages.intrant.unite'),
            __('messages.intrant.stock_actuel'),
            __('messages.intrant.seuil_critique'),
            __('messages.intrant.actif'),
            '',
        ]">
            @forelse ($intrants as $intrant)
                <tr>
                    <td>{{ $intrant->nom }}</td>
                    <td>{{ __('messages.intrant.type_' . $intrant->type->value) }}</td>
                    <td>{{ $intrant->unite }}</td>
                    <td>
                        @if (bccomp((string) $intrant->stock_actuel, (string) $intrant->seuil_critique, 3) <= 0)
                            <x-badge statut="danger" :libelle="$intrant->stock_actuel" />
                        @else
                            {{ $intrant->stock_actuel }}
                        @endif
                    </td>
                    <td>{{ $intrant->seuil_critique }}</td>
                    <td>
                        <x-badge :statut="$intrant->actif ? 'actif' : 'inactif'"
                                 :libelle="$intrant->actif ? '✓' : '✗'" />
                    </td>
                    <td>
                        <x-bouton :href="route('intrants.show', $intrant)" type="ghost">
                            {{ __('messages.intrant.voir') }}
                        </x-bouton>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ __('messages.intrant.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $intrants->links() }}
    </x-carte>
@endsection