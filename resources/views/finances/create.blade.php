@extends('layouts.app', ['title' => __('messages.finance.nouvelle')])

@section('content')
    <x-carte :titre="__('messages.finance.nouvelle')">
        <form method="POST" action="{{ route('finances.store') }}" class="rz-form">
            @csrf

            <x-champ name="type" type="select" :label="__('messages.finance.type')" required>
                <option value="">{{ __('messages.campagne.choisir') }}</option>
                <option value="depense" @selected(old('type') === 'depense')>{{ __('messages.finance.type_depense') }}</option>
                <option value="recette" @selected(old('type') === 'recette')>{{ __('messages.finance.type_recette') }}</option>
            </x-champ>

            <x-champ name="categorie" type="select" :label="__('messages.finance.categorie')" required>
                <option value="">{{ __('messages.campagne.choisir') }}</option>
                @foreach (\App\Services\FinanceService::CATEGORIES as $cat)
                    <option value="{{ $cat }}" @selected(old('categorie') === $cat)>
                        {{ __('messages.finance.categorie_' . $cat) }}
                    </option>
                @endforeach
            </x-champ>

            <x-champ name="montant" type="number" step="0.01" :label="__('messages.finance.montant')" required />

            <x-champ name="campagne_id" type="select" :label="__('messages.finance.campagne')">
                <option value="">—</option>
                @foreach ($campagnes as $campagne)
                    <option value="{{ $campagne->id }}" @selected(old('campagne_id') == $campagne->id)>
                        {{ $campagne->nom }}
                    </option>
                @endforeach
            </x-champ>

            <x-champ name="note_confidentielle" type="textarea" :label="__('messages.finance.note')" />
            <x-champ name="date_operation" type="date" :label="__('messages.finance.date')" required />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection