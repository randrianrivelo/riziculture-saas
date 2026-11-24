@extends('layouts.app', ['title' => __('messages.technicien.nouveau')])

@section('content')
    <x-carte :titre="__('messages.technicien.nouveau')">
        <form method="POST" action="{{ route('responsable.techniciens.store') }}" class="rz-form">
            @csrf

            <x-champ name="nom" :label="__('messages.technicien.nom')" required />
            <x-champ name="email" type="email" :label="__('messages.technicien.email')" required />
            <x-champ name="telephone" :label="__('messages.technicien.telephone')" />
            <x-champ name="password" type="password" :label="__('messages.technicien.mot_de_passe')" required />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection