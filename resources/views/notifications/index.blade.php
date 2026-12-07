@extends('layouts.app', ['title' => __('messages.notification.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.notification.titre') }}</h1>
            @if ($notifications->count() > 0)
                <form method="POST" action="{{ route('notifications.tout_lues') }}">
                    @csrf @method('PATCH')
                    <x-bouton type="ghost">{{ __('messages.notification.tout_lues') }}</x-bouton>
                </form>
            @endif
        </div>

        <x-barre-recherche :route="route('notifications.index')" placeholder="Rechercher dans les notifications..." />

        @forelse ($notifications as $notification)
            <div class="rz-notification {{ $notification->read_at ? '' : 'rz-notification--unread' }}">
                <div>
                    {{ $notification->data['message'] ?? '—' }}
                    <span class="rz-notification__date">
                        {{ $notification->created_at?->format('d/m/Y H:i') }}
                    </span>
                </div>
                @unless ($notification->read_at)
                    <form method="POST" action="{{ route('notifications.lue', $notification->id) }}">
                        @csrf @method('PATCH')
                        <x-bouton type="ghost">{{ __('messages.notification.marquer_lue') }}</x-bouton>
                    </form>
                @endunless
            </div>
        @empty
            <p>{{ __('messages.notification.aucune') }}</p>
        @endforelse

        {{ $notifications->links() }}
    </x-carte>
@endsection
