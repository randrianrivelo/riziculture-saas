<?php

namespace App\Exceptions;

use Exception;

class StockInsuffisantException extends Exception
{
    public function __construct(public readonly string $stockDisponible)
    {
        parent::__construct(__('messages.stock.insuffisant', ['disponible' => $stockDisponible]));
    }
}