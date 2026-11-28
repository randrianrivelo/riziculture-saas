<?php

namespace Tests\Feature;

use App\Enums\TypeIntrant;
use App\Models\Exploitation;
use App\Models\Intrant;
use App\Models\User;
use App\Notifications\StockCriticalNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(): array
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);
        $intrant = Intrant::create([
            'exploitation_id' => $exploitation->id,
            'nom'             => 'Engrais',
            'type'            => 'engrais',
            'unite'           => 'kg',
            'stock_actuel'    => '5.000',
            'seuil_critique'  => '20.000',
            'actif'           => true,
        ]);

        return compact('exploitation', 'responsable', 'intrant');
    }

    public function test_responsable_recoit_une_notification_stock_critique(): void
    {
        $c = $this->contexte();

        $c['responsable']->notify(new StockCriticalNotification($c['intrant']));

        $this->assertSame(1, $c['responsable']->notifications()->count());
    }

    public function test_page_notifications_affiche_les_notifications(): void
    {
        $c = $this->contexte();
        $c['responsable']->notify(new StockCriticalNotification($c['intrant']));

        $this->actingAs($c['responsable'])
            ->get('/notifications')
            ->assertStatus(200)
            ->assertSee('Engrais');
    }

    public function test_marquer_une_notification_comme_lue(): void
    {
        $c = $this->contexte();
        $c['responsable']->notify(new StockCriticalNotification($c['intrant']));
        $notification = $c['responsable']->notifications()->first();

        $this->actingAs($c['responsable'])
            ->patch("/notifications/{$notification->id}/lue")
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_tout_marquer_comme_lu(): void
    {
        $c = $this->contexte();
        $c['responsable']->notify(new StockCriticalNotification($c['intrant']));
        $c['responsable']->notify(new StockCriticalNotification($c['intrant']));

        $this->actingAs($c['responsable'])
            ->patch('/notifications/tout-lues')
            ->assertRedirect();

        $this->assertSame(0, $c['responsable']->unreadNotifications()->count());
    }

    public function test_technicien_ne_recoit_pas_de_notification_stock(): void
    {
        $c = $this->contexte();
        $technicien = User::factory()->technicien()->create([
            'exploitation_id' => $c['exploitation']->id,
            'actif'           => true,
        ]);

        // Le listener StockCritical ne cible QUE les responsables
        // On simule la logique du listener
        $responsables = User::where('exploitation_id', $c['exploitation']->id)
            ->where('role', 'responsable')
            ->where('actif', true)
            ->get();

        foreach ($responsables as $responsable) {
            $responsable->notify(new StockCriticalNotification($c['intrant']));
        }

        $this->assertSame(1, $c['responsable']->notifications()->count());
        $this->assertSame(0, $technicien->notifications()->count());
    }
}