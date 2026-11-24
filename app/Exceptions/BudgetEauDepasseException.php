<?php

namespace App\Exceptions;

use Exception;

class BudgetEauDepasseException extends Exception
{
    public function __construct(public readonly string $volumeRestant)
    {
        parent::__construct(__('messages.irrigation.budget_depasse', ['restant' => $volumeRestant]));
    }
}