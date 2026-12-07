@extends('layouts.app', ['title' => __('messages.variete.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.variete.titre') }}</h1>
            <x-bouton :href="route('admin.varietes.create')" type="primary">
                {{ __('messages.variete.nouvelle') }}
            </x-bouton>
        </div>

        <x-barre-recherche :route="route('admin.varietes.index')" placeholder="Rechercher une variété..." />

        <x-tableau :entetes="[
            __('messages.variete.nom'),
            __('messages.variete.cycle'),
            __('messages.variete.rendement'),
            __('messages.variete.source'),
            __('messages.variete.statut'),
            '',
        ]">
            @forelse ($varietes as $variete)
                <tr>
                    <td>{{ $variete->nom }}</td>
                    <td>{{ $variete->cycle_jours }} j</td>
                    <td>{{ $variete->rendement_reference ?? '—' }} kg/ha</td>
                    <td>{{ $variete->source }}</td>
                    <td>
                        <x-badge :statut="$variete->archive ? 'inactif' : 'actif'"
                                 :libelle="$variete->archive ? __('messages.variete.archivee_label') : __('messages.variete.active_label')" />
                    </td>
                    <td>
                        <x-bouton :href="route('admin.varietes.edit', $variete)" type="ghost">
                            {{ __('messages.admin.modifier') }}
                        </x-bouton>
                        <x-bouton :href="route('admin.varietes.calendriers.index', $variete)" type="ghost">
                            {{ __('messages.variete.calendriers') }}
                        </x-bouton>
                        @unless ($variete->archive)
                            <form method="POST" action="{{ route('admin.varietes.archiver', $variete) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <x-bouton type="ghost">{{ __('messages.variete.archiver') }}</x-bouton>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">{{ __('messages.variete.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $varietes->links() }}
    </x-carte>
@endsection
