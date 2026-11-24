@extends('layouts.app', ['title' => __('messages.technicien.modifier')])

@section('content')
    <x-carte :titre="__('messages.technicien.modifier')">
        <form method="POST" action="{{ route('responsable.techniciens.update', $technicien) }}" class="rz-form">
            @csrf
            @method('PUT')

            <x-champ name="nom" :label="__('messages.technicien.nom')" :value="$technicien->nom" required />
            <x-champ name="email" type="email" :label="__('messages.technicien.email')" :value="$technicien->email" required />
            <x-champ name="telephone" :label="__('messages.technicien.telephone')" :value="$technicien->telephone" />
            <x-champ name="password" type="password" :label="__('messages.technicien.nouveau_mot_de_passe')" />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection