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

    /**
     * Le responsable ne peut créer QUE des techniciens de SON exploitation.
     * Le rôle cible est vérifié côté contrôleur, pas ici.
     */
    public function createTechnicien(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }
}