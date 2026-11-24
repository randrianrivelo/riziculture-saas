<?php

namespace App\Policies;

use App\Models\Campagne;
use App\Models\Irrigation;
use App\Models\User;

class IrrigationPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Irrigation $irrigation): bool
    {
        return $irrigation->exploitation_id === $user->exploitation_id;
    }

    /**
     * Responsable et technicien peuvent irriguer, mais uniquement sur une
     * campagne de leur exploitation ET active.
     */
    public function create(User $user, ?Campagne $campagne = null): bool
    {
        if (! in_array($user->role?->value, ['responsable', 'technicien'], true)) {
            return false;
        }

        if ($campagne === null) {
            return true;
        }

        return $campagne->exploitation_id === $user->exploitation_id
            && $campagne->statut?->value === 'active';
    }
}