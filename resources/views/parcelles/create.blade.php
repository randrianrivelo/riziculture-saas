@extends('layouts.app', ['title' => __('messages.parcelle.nouvelle')])

@section('content')
    <x-carte :titre="__('messages.parcelle.nouvelle')">
        <form method="POST" action="{{ route('parcelles.store') }}" class="rz-form">
            @csrf

            <x-champ name="code" :label="__('messages.parcelle.code')" required />
            <x-champ name="nom" :label="__('messages.parcelle.nom')" required />
            <x-champ name="superficie_ha" type="number" step="0.01" :label="__('messages.parcelle.superficie')" required />
            <x-champ name="localisation" :label="__('messages.parcelle.localisation')" />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection