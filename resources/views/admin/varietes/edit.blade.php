@extends('layouts.app', ['title' => __('messages.variete.modifier')])

@section('content')
    <x-carte :titre="__('messages.variete.modifier')">
        <form method="POST" action="{{ route('admin.varietes.update', $variete) }}" class="rz-form">
            @csrf
            @method('PUT')

            <x-champ name="nom" :label="__('messages.variete.nom')" :value="$variete->nom" required />
            <x-champ name="cycle_jours" type="number" :label="__('messages.variete.cycle')" :value="$variete->cycle_jours" required />
            <x-champ name="rendement_reference" type="number" step="0.01" :label="__('messages.variete.rendement')" :value="$variete->rendement_reference" />
            <x-champ name="source" :label="__('messages.variete.source')" :value="$variete->source" required />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection