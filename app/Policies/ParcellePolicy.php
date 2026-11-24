<?php

namespace App\Policies;

use App\Models\Parcelle;
use App\Models\User;

class ParcellePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Parcelle $parcelle): bool
    {
        if ($user->role?->value === 'administrateur') {
            return false; // aucun accès métier
        }

        return $parcelle->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }

    public function update(User $user, Parcelle $parcelle): bool
    {
        return $user->role?->value === 'responsable'
            && $parcelle->exploitation_id === $user->exploitation_id;
    }
}