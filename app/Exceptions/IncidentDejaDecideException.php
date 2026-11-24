<?php

namespace App\Exceptions;

use Exception;

class IncidentDejaDecideException extends Exception
{
    public function __construct()
    {
        parent::__construct(__('messages.incident.deja_decide'));
    }
}