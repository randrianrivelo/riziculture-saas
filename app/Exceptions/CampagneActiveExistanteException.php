<?php

namespace App\Exceptions;

use Exception;

class CampagneActiveExistanteException extends Exception
{
    public function __construct()
    {
        parent::__construct(__('messages.campagne.active_existe'));
    }
}