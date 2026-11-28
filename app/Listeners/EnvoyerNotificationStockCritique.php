<?php

namespace App\Listeners;

use App\Events\StockCritical;
use App\Models\User;

class EnvoyerNotificationStockCritique
{
    public function handle(StockCritical $event): void
    {
        // Pas de doublon : on vérifie s'il existe déjà une notification non lue
        // pour ce même intrant dans les données de la notification.
        $dejaNotifie = \Illuminate\Support\Facades\DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('data', 'like', '%"intrant_id":' . $event->intrant->id . '%')
            ->whereNull('read_at')
            ->exists();

        if ($dejaNotifie) {
            return;
        }

        $responsables = User::where('exploitation_id', $event->intrant->exploitation_id)
            ->where('role', 'responsable')
            ->where('actif', true)
            ->get();

        foreach ($responsables as $responsable) {
            $responsable->notify(new \App\Notifications\StockCriticalNotification($event->intrant));
        }
    }
}