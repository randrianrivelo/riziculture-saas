<?php

namespace Tests\Feature;

use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Parcelle;
use App\Models\Recolte;
use App\Models\User;
use App\Models\VarieteRiz;
use App\Services\RecolteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecolteTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(string $statut = 'active'): array
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);
        $parcelle = Parcelle::create([
            'exploitation_id' => $exploitation->id,
            'code' => 'P1', 'nom' => 'P', 'superficie_ha' => 1, 'etat' => 'active',
        ]);
        $variete = VarieteRiz::create([
            'nom' => 'X265', 'cycle_jours' => 120, 'rendement_reference' => 4,
            'source' => 'TEST', 'archive' => false,
        ]);
        $campagne = Campagne::create([
            'exploitation_id' => $exploitation->id,
            'parcelle_id'     => $parcelle->id,
            'variete_id'      => $variete->id,
            'nom'             => 'C',
            'date_debut'      => now()->subDays(30)->toDateString(),
            'date_fin_prevue' => now()->addDays(60)->toDateString(),
            'statut'          => $statut,
            'budget_eau_m3'   => 500,
        ]);

        return compact('exploitation', 'responsable', 'campagne');
    }

    public function test_recolte_enregistree_sur_campagne_active(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(RecolteService::class)->enregistrer($c['campagne'], $c['responsable'], [
            'quantite_kg'  => 500,
            'date_recolte' => now()->toDateString(),
        ]);

        $this->assertSame(1, Recolte::count());
        $this->assertSame('500.00', Recolte::first()->quantite_kg);
    }

    public function test_recolte_refusee_sur_campagne_terminee(): void
    {
        $c = $this->contexte('terminee');
        $this->actingAs($c['responsable']);

        $this->expectException(\InvalidArgumentException::class);
        app(RecolteService::class)->enregistrer($c['campagne'], $c['responsable'], [
            'quantite_kg'  => 500,
            'date_recolte' => now()->toDateString(),
        ]);
    }
}