@extends('layouts.app', ['title' => __('messages.admin.utilisateurs')])

@section('content')
    <x-carte :titre="__('messages.admin.utilisateurs')">
        <x-barre-recherche :route="route('admin.users.index')" placeholder="Rechercher par nom ou email..." />

        <x-tableau :entetes="[
            __('messages.admin.nom'),
            __('messages.admin.email'),
            __('messages.admin.role'),
            __('messages.admin.exploitation'),
            __('messages.admin.actif'),
            '',
        ]">
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->nom }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role?->libelle() }}</td>
                    <td>{{ $user->exploitation?->nom ?? '—' }}</td>
                    <td>
                        <x-badge :statut="$user->actif ? 'actif' : 'inactif'" :libelle="$user->actif ? '✓' : '✗'" />
                    </td>
                    <td>
                        @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <select name="role" onchange="this.form.submit()" class="rz-field__input">
                                    @foreach (\App\Enums\Role::cases() as $role)
                                        <option value="{{ $role->value }}" @selected($user->role === $role)>
                                            {{ $role->libelle() }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('admin.users.actif', $user) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <x-bouton type="ghost">
                                    {{ $user->actif ? __('messages.admin.desactiver') : __('messages.admin.activer') }}
                                </x-bouton>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-tableau>

        {{ $users->links() }}
    </x-carte>
@endsection
