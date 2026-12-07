<?php

namespace App\Notifications;

use App\Models\Intrant;
use Illuminate\Notifications\Notification;

class StockCriticalNotification extends Notification
{
    public function __construct(public Intrant $intrant)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'intrant_id' => $this->intrant->id,
            'intrant_nom'=> $this->intrant->nom,
            'message'    => __('messages.stock.notification_critique', [
                'nom'   => $this->intrant->nom,
                'stock' => $this->intrant->stock_actuel,
                'seuil' => $this->intrant->seuil_critique,
            ]),
        ];
    }
}