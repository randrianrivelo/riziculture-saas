<?php

namespace App\Policies;

use App\Models\Incident;
use App\Models\User;

class IncidentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->value, ['responsable', 'technicien'], true);
    }

    public function view(User $user, Incident $incident): bool
    {
        return $incident->exploitation_id === $user->exploitation_id;
    }

    /** Déclaration : technicien uniquement. */
    public function declarer(User $user): bool
    {
        return $user->role?->value === 'technicien';
    }

    /** Décision : responsable uniquement, sur un incident de son exploitation. */
    public function decider(User $user, Incident $incident): bool
    {
        return $user->role?->value === 'responsable'
            && $incident->exploitation_id === $user->exploitation_id;
    }
}