@extends('layouts.app', ['title' => __('messages.technicien.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.technicien.titre') }}</h1>
            <x-bouton :href="route('responsable.techniciens.create')" type="primary">
                {{ __('messages.technicien.nouveau') }}
            </x-bouton>
        </div>

        <x-barre-recherche :route="route('responsable.techniciens.index')" placeholder="Rechercher par nom ou email..." />

        <x-tableau :entetes="[
            __('messages.technicien.nom'),
            __('messages.technicien.email'),
            __('messages.technicien.telephone'),
            __('messages.technicien.actif'),
            '',
        ]">
            @forelse ($techniciens as $technicien)
                <tr>
                    <td>{{ $technicien->nom }}</td>
                    <td>{{ $technicien->email }}</td>
                    <td>{{ $technicien->telephone ?? '—' }}</td>
                    <td>
                        <x-badge :statut="$technicien->actif ? 'actif' : 'inactif'"
                                 :libelle="$technicien->actif ? __('messages.technicien.actif_label') : __('messages.technicien.inactif_label')" />
                    </td>
                    <td>
                        <x-bouton :href="route('responsable.techniciens.edit', $technicien)" type="ghost">
                            {{ __('messages.admin.modifier') }}
                        </x-bouton>
                        <form method="POST" action="{{ route('responsable.techniciens.actif', $technicien) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <x-bouton type="ghost">
                                {{ $technicien->actif ? __('messages.admin.desactiver') : __('messages.admin.activer') }}
                            </x-bouton>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">{{ __('messages.technicien.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $techniciens->links() }}
    </x-carte>
@endsection
