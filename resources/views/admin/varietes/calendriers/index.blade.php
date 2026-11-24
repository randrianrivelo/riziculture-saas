@extends('layouts.app', ['title' => __('messages.calendrier.titre') . ' — ' . $variete->nom])

@section('content')
    <x-carte :titre="__('messages.calendrier.titre') . ' — ' . $variete->nom">
        <form method="POST" action="{{ route('admin.varietes.calendriers.store', $variete) }}" class="rz-form">
            @csrf
            <div class="rz-form-row">
                <x-champ name="etape" :label="__('messages.calendrier.etape')" required />
                <x-champ name="jour_debut" type="number" :label="__('messages.calendrier.jour_debut')" required />
                <x-champ name="jour_fin" type="number" :label="__('messages.calendrier.jour_fin')" required />
                <x-bouton type="primary">{{ __('messages.calendrier.ajouter') }}</x-bouton>
            </div>
        </form>

        <x-tableau :entetes="[
            __('messages.calendrier.etape'),
            __('messages.calendrier.jour_debut'),
            __('messages.calendrier.jour_fin'),
            '',
        ]">
            @forelse ($etapes as $etape)
                <tr>
                    <td>{{ $etape->etape }}</td>
                    <td>{{ $etape->jour_debut }}</td>
                    <td>{{ $etape->jour_fin }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.varietes.calendriers.destroy', [$variete, $etape]) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <x-bouton type="danger">{{ __('messages.calendrier.supprimer') }}</x-bouton>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">{{ __('messages.calendrier.aucune') }}</td></tr>
            @endforelse
        </x-tableau>
    </x-carte>
@endsection