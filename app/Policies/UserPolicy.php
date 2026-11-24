<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['administrateur', 'responsable'], true);
    }

    public function view(User $user, User $target): bool
    {
        if ($user->role?->value === 'administrateur') {
            return true;
        }

        // Responsable : uniquement les techniciens de SA exploitation
        return $user->role?->value === 'responsable'
            && $target->role?->value === 'technicien'
            && $target->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->value, ['administrateur', 'responsable'], true);
    }

    public function update(User $user, User $target): bool
    {
        return $this->view($user, $target);
    }
}