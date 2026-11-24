<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VarieteRiz;

class VarieteRizPolicy
{
    /** Tous les rôles authentifiés peuvent lire les variétés. */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, VarieteRiz $variete): bool
    {
        return true;
    }

    /** Écriture : administrateur uniquement. */
    public function create(User $user): bool
    {
        return $user->role?->value === 'administrateur';
    }

    public function update(User $user, VarieteRiz $variete): bool
    {
        return $user->role?->value === 'administrateur';
    }

    public function delete(User $user, VarieteRiz $variete): bool
    {
        return $user->role?->value === 'administrateur';
    }
}