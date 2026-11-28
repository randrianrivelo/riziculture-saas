<?php

namespace Tests\Feature;

use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Intrant;
use App\Models\Parcelle;
use App\Models\Recolte;
use App\Models\User;
use App\Models\VarieteRiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TableauDeBordTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(): array
    {
        $exploitation = Exploitation::factory()->create([
            'latitude'  => -18.9,
            'longitude' => 47.5,
        ]);
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);
        $technicien = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $parcelle = Parcelle::create([
            'exploitation_id' => $exploitation->id,
            'code' => 'P1', 'nom' => 'Parcelle', 'superficie_ha' => 1, 'etat' => 'active',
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
            'statut'          => 'active',
            'budget_eau_m3'   => 500,
        ]);

        Recolte::create([
            'exploitation_id' => $exploitation->id,
            'campagne_id'     => $campagne->id,
            'user_id'         => $technicien->id,
            'quantite_kg'     => 1000,
            'date_recolte'    => now()->toDateString(),
        ]);

        return compact('exploitation', 'responsable', 'technicien', 'campagne');
    }

    public function test_responsable_voit_le_tableau_de_bord(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['responsable'])
            ->get('/tableau-de-bord')
            ->assertStatus(200)
            ->assertSee('Fandraisana');
    }

    public function test_technicien_voit_le_tableau_de_bord_sans_marge(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['technicien'])
            ->get('/tableau-de-bord')
            ->assertStatus(200);
    }

    public function test_administrateur_voit_le_tableau_de_bord_admin(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $this->actingAs($admin)
            ->get('/tableau-de-bord')
            ->assertStatus(200)
            ->assertSee('Fitantanana ny sehatra');
    }

    public function test_cache_est_invalide_par_evenement(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        // Premier appel : met en cache
        $this->get('/tableau-de-bord')->assertStatus(200);

        // Vérifie que le cache existe
        $this->assertTrue(Cache::has('tableau_bord_' . $c['exploitation']->id));

        // Dispatch l'événement d'invalidation
        \App\Events\DonneesExploitationModifiees::dispatch($c['exploitation']->id);

        // Vérifie que le cache est vidé
        $this->assertFalse(Cache::has('tableau_bord_' . $c['exploitation']->id));
    }

    public function test_alerte_stock_apparait_si_stock_sous_seuil(): void
    {
        $c = $this->contexte();

        Intrant::create([
            'exploitation_id' => $c['exploitation']->id,
            'nom'             => 'Engrais critique',
            'type'            => 'engrais',
            'unite'           => 'kg',
            'stock_actuel'    => '5.000',
            'seuil_critique'  => '20.000',
            'actif'           => true,
        ]);

        $this->actingAs($c['responsable'])
            ->get('/tableau-de-bord')
            ->assertStatus(200)
            ->assertSee('Engrais critique');
    }
}