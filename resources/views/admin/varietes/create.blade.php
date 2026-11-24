@extends('layouts.app', ['title' => __('messages.variete.nouvelle')])

@section('content')
    <x-carte :titre="__('messages.variete.nouvelle')">
        <form method="POST" action="{{ route('admin.varietes.store') }}" class="rz-form">
            @csrf

            <x-champ name="nom" :label="__('messages.variete.nom')" required />
            <x-champ name="cycle_jours" type="number" :label="__('messages.variete.cycle')" required />
            <x-champ name="rendement_reference" type="number" step="0.01" :label="__('messages.variete.rendement')" />
            <x-champ name="source" :label="__('messages.variete.source')" required />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection