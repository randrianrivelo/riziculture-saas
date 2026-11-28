@extends('layouts.app', ['title' => __('messages.intrant.nouveau')])

@section('content')
    <x-carte :titre="__('messages.intrant.nouveau')">
        <form method="POST" action="{{ route('intrants.store') }}" class="rz-form">
            @csrf

            <x-champ name="nom" :label="__('messages.intrant.nom')" required />

            <x-champ name="type" type="select" :label="__('messages.intrant.type')" required>
                <option value="">{{ __('messages.campagne.choisir') }}</option>
                <option value="semence" @selected(old('type') === 'semence')>{{ __('messages.intrant.type_semence') }}</option>
                <option value="engrais" @selected(old('type') === 'engrais')>{{ __('messages.intrant.type_engrais') }}</option>
                <option value="pesticide" @selected(old('type') === 'pesticide')>{{ __('messages.intrant.type_pesticide') }}</option>
                <option value="autre" @selected(old('type') === 'autre')>{{ __('messages.intrant.type_autre') }}</option>
            </x-champ>

            <x-champ name="unite" :label="__('messages.intrant.unite')" required />
            <x-champ name="seuil_critique" type="number" step="0.001" :label="__('messages.intrant.seuil_critique')" required />
            <x-champ name="stock_initial" type="number" step="0.001" :label="__('messages.intrant.stock_initial')" />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection