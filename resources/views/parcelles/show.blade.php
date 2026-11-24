@extends('layouts.app', ['title' => $parcelle->nom])

@section('content')
    <div class="rz-card">
        <h1>{{ $parcelle->nom }} ({{ $parcelle->code }})</h1>
        <dl class="rz-dl">
            <dt>{{ __('messages.parcelle.superficie') }}</dt>
            <dd>{{ $parcelle->superficie_ha }} ha</dd>

            <dt>{{ __('messages.parcelle.etat') }}</dt>
            <dd>{{ $parcelle->etat?->value }}</dd>

            <dt>{{ __('messages.parcelle.localisation') }}</dt>
            <dd>{{ $parcelle->localisation ?? '—' }}</dd>
        </dl>
    </div>
@endsection