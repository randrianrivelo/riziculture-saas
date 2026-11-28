@extends('layouts.app', ['title' => $intrant->nom])

@section('content')
    <x-carte :titre="$intrant->nom">
        <dl class="rz-dl">
            <dt>{{ __('messages.intrant.type') }}</dt>
            <dd>{{ __('messages.intrant.type_' . $intrant->type->value) }}</dd>

            <dt>{{ __('messages.intrant.unite') }}</dt>
            <dd>{{ $intrant->unite }}</dd>

            <dt>{{ __('messages.intrant.stock_actuel') }}</dt>
            <dd>{{ $intrant->stock_actuel }}</dd>

            <dt>{{ __('messages.intrant.seuil_critique') }}</dt>
            <dd>{{ $intrant->seuil_critique }}</dd>
        </dl>
    </x-carte>

    @can('update', $intrant)
        <x-carte :titre="__('messages.stock.nouveau_mouvement')">
            <form method="POST" action="{{ route('intrants.mouvements.store', $intrant) }}" class="rz-form">
                @csrf

                <x-champ name="type" type="select" :label="__('messages.stock.type')" required>
                    <option value="entree" @selected(old('type') === 'entree')>{{ __('messages.stock.type_entree') }}</option>
                    <option value="sortie" @selected(old('type') === 'sortie')>{{ __('messages.stock.type_sortie') }}</option>
                    <option value="ajustement" @selected(old('type') === 'ajustement')>{{ __('messages.stock.type_ajustement') }}</option>
                </x-champ>

                <x-champ name="quantite" type="number" step="0.001" :label="__('messages.stock.quantite')" required />
                <x-champ name="motif" :label="__('messages.stock.motif')" />
                <x-champ name="date_mouvement" type="date" :label="__('messages.stock.date')" required />

                <x-bouton type="primary">{{ __('messages.stock.mouvement') }}</x-bouton>
            </form>
        </x-carte>
    @endcan

    @can('consommer', $intrant)
        <x-carte :titre="__('messages.stock.type_consommation')">
            <form method="POST" action="{{ route('intrants.mouvements.store', $intrant) }}" class="rz-form">
                @csrf
                <input type="hidden" name="type" value="consommation">

                <x-champ name="campagne_id" type="select" :label="__('messages.stock.campagne')" required>
                    <option value="">{{ __('messages.campagne.choisir') }}</option>
                    @foreach (\App\Models\Campagne::where('statut', 'active')->orderByDesc('date_debut')->get() as $campagne)
                        <option value="{{ $campagne->id }}" @selected(old('campagne_id') == $campagne->id)>
                            {{ $campagne->nom }} — {{ $campagne->parcelle?->code }}
                        </option>
                    @endforeach
                </x-champ>

                <x-champ name="quantite" type="number" step="0.001" :label="__('messages.stock.quantite')" required />
                <x-champ name="motif" :label="__('messages.stock.motif')" />
                <x-champ name="date_mouvement" type="date" :label="__('messages.stock.date')" required />

                <x-bouton type="primary">{{ __('messages.stock.mouvement') }}</x-bouton>
            </form>
        </x-carte>
    @endcan

    <x-carte :titre="__('messages.stock.historique')">
        <x-tableau :entetes="[
            __('messages.stock.date'),
            __('messages.stock.type'),
            __('messages.stock.quantite'),
            __('messages.stock.motif'),
        ]">
            @forelse ($mouvements as $mouvement)
                <tr>
                    <td>{{ $mouvement->date_mouvement?->format('d/m/Y') }}</td>
                    <td>{{ __('messages.stock.type_' . $mouvement->type->value) }}</td>
                    <td>
                        @if ($mouvement->sens === 1)
                            <span style="color: green">+{{ $mouvement->quantite }}</span>
                        @else
                            <span style="color: red">-{{ $mouvement->quantite }}</span>
                        @endif
                    </td>
                    <td>{{ $mouvement->motif ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">{{ __('messages.stock.aucun') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $mouvements->links() }}
    </x-carte>
@endsection