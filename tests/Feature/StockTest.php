<?php

namespace Tests\Feature;

use App\Events\StockCritical;
use App\Exceptions\StockInsuffisantException;
use App\Models\Exploitation;
use App\Models\Intrant;
use App\Models\MouvementStock;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class StockTest extends TestCase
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
            'stock_actuel'    => '0.000',
            'seuil_critique'  => '20.000',
            'actif'           => true,
        ]);

        return compact('exploitation', 'responsable', 'intrant');
    }

    public function test_entree_augmente_le_stock(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(StockService::class)->entree($c['intrant'], $c['responsable'], '100', now()->toDateString());

        $this->assertSame('100.000', $c['intrant']->fresh()->stock_actuel);
        $this->assertSame(1, MouvementStock::count());
        $this->assertSame(1, MouvementStock::first()->sens);
    }

    public function test_sortie_diminue_le_stock(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(StockService::class)->entree($c['intrant'], $c['responsable'], '100', now()->toDateString());
        app(StockService::class)->sortie($c['intrant'], $c['responsable'], '30', now()->toDateString());

        $this->assertSame('70.000', $c['intrant']->fresh()->stock_actuel);
    }

    public function test_stock_insuffisant_leve_exception_et_rien_ecrit(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(StockService::class)->entree($c['intrant'], $c['responsable'], '10', now()->toDateString());

        $this->expectException(StockInsuffisantException::class);
        app(StockService::class)->sortie($c['intrant'], $c['responsable'], '50', now()->toDateString());
    }

    public function test_stock_a_zero_est_autorise(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(StockService::class)->entree($c['intrant'], $c['responsable'], '10', now()->toDateString());
        app(StockService::class)->sortie($c['intrant'], $c['responsable'], '10', now()->toDateString());

        $this->assertSame('0.000', $c['intrant']->fresh()->stock_actuel);
    }

    public function test_franchissement_seuil_emet_stock_critical(): void
    {
        Event::fake([StockCritical::class]);

        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(StockService::class)->entree($c['intrant'], $c['responsable'], '30', now()->toDateString());
        app(StockService::class)->sortie($c['intrant'], $c['responsable'], '15', now()->toDateString());

        // Stock = 15 <= seuil 20 → événement émis
        Event::assertDispatched(StockCritical::class);
    }

    public function test_mouvement_est_immuable(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        $mouvement = app(StockService::class)->entree($c['intrant'], $c['responsable'], '10', now()->toDateString());

        $this->expectException(\LogicException::class);
        $mouvement->quantite = '20';
        $mouvement->save();
    }
}