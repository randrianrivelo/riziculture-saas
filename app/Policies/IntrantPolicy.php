<?php

namespace App\Policies;

use App\Models\Intrant;
use App\Models\User;

class IntrantPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Intrant $intrant): bool
    {
        return $intrant->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }

    public function update(User $user, Intrant $intrant): bool
    {
        return $user->role?->value === 'responsable'
            && $intrant->exploitation_id === $user->exploitation_id;
    }

    /** Consommation : technicien et responsable. */
    public function consommer(User $user, Intrant $intrant): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true)
            && $intrant->exploitation_id === $user->exploitation_id;
    }
}