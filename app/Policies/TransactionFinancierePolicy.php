<?php

namespace App\Policies;

use App\Models\TransactionFinanciere;
use App\Models\User;

class TransactionFinancierePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }

    public function view(User $user, TransactionFinanciere $transaction): bool
    {
        return $user->role?->value === 'responsable'
            && $transaction->exploitation_id === $user->exploitation_id;
    }

    public function create(User $user): bool
    {
        return $user->role?->value === 'responsable';
    }
}