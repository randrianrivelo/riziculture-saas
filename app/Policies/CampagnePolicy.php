<?php

namespace App\Policies;

use App\Models\Campagne;
use App\Models\User;

class CampagnePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Campagne $campagne): bool
    {
        if ($user->role?->value === 'administrateur') {
            return false;
        }
        return $campagne->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }

    public function update(User $user, Campagne $campagne): bool
    {
        return $user->role?->value === 'responsable'
            && $campagne->exploitation_id === $user->exploitation_id;
    }
}