<?php

namespace App\Policies;

use App\Models\Recolte;
use App\Models\User;

class RecoltePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Recolte $recolte): bool
    {
        return $recolte->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }
}