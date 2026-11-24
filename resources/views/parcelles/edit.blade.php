@extends('layouts.app', ['title' => __('messages.parcelle.modifier')])

@section('content')
    <x-carte :titre="__('messages.parcelle.modifier')">
        <form method="POST" action="{{ route('parcelles.update', $parcelle) }}" class="rz-form">
            @csrf
            @method('PUT')

            <x-champ name="code" :label="__('messages.parcelle.code')" :value="$parcelle->code" required />
            <x-champ name="nom" :label="__('messages.parcelle.nom')" :value="$parcelle->nom" required />
            <x-champ name="superficie_ha" type="number" step="0.01" :label="__('messages.parcelle.superficie')" :value="$parcelle->superficie_ha" required />
            <x-champ name="localisation" :label="__('messages.parcelle.localisation')" :value="$parcelle->localisation" />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection