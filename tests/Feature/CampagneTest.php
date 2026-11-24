<?php

namespace Tests\Feature;

use App\Enums\StatutCampagne;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\VarieteRiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampagneTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(): array
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);
        $parcelle = Parcelle::create([
            'exploitation_id' => $exploitation->id,
            'code'            => 'P1',
            'nom'             => 'Parcelle test',
            'superficie_ha'   => 1.5,
            'etat'            => 'active',
        ]);
        $variete = VarieteRiz::create([
            'nom'                 => 'X265',
            'cycle_jours'         => 120,
            'rendement_reference' => 4.5,
            'source'              => 'TEST',
            'archive'             => false,
        ]);

        return compact('exploitation', 'responsable', 'parcelle', 'variete');
    }

    public function test_creation_campagne_reussie(): void
    {
        $c = $this->contexte();

        $response = $this->actingAs($c['responsable'])->post('/campagnes', [
            'nom'             => 'Campagne 1',
            'parcelle_id'     => $c['parcelle']->id,
            'variete_id'      => $c['variete']->id,
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'budget_eau_m3'   => 500,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('campagnes', ['nom' => 'Campagne 1', 'statut' => 'active']);
    }

    public function test_une_seule_campagne_active_par_parcelle(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['responsable'])->post('/campagnes', [
            'nom'             => 'Campagne 1',
            'parcelle_id'     => $c['parcelle']->id,
            'variete_id'      => $c['variete']->id,
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'budget_eau_m3'   => 500,
        ]);

        $response = $this->actingAs($c['responsable'])->post('/campagnes', [
            'nom'             => 'Campagne 2',
            'parcelle_id'     => $c['parcelle']->id,
            'variete_id'      => $c['variete']->id,
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'budget_eau_m3'   => 500,
        ]);

        $response->assertSessionHasErrors('parcelle_id');
        $this->assertSame(1, Campagne::where('parcelle_id', $c['parcelle']->id)->count());
    }

    public function test_parcelle_d_une_autre_exploitation_refusee(): void
    {
        $c = $this->contexte();
        $autreExploitation = Exploitation::factory()->create();
        $parcelleAutre = Parcelle::create([
            'exploitation_id' => $autreExploitation->id,
            'code'            => 'PA',
            'nom'             => 'Parcelle autre',
            'superficie_ha'   => 1,
            'etat'            => 'active',
        ]);

        $response = $this->actingAs($c['responsable'])->post('/campagnes', [
            'nom'             => 'Campagne',
            'parcelle_id'     => $parcelleAutre->id,
            'variete_id'      => $c['variete']->id,
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'budget_eau_m3'   => 500,
        ]);

        $response->assertSessionHasErrors('parcelle_id');
    }

    public function test_cloture_campagne(): void
    {
        $c = $this->contexte();
        $campagne = Campagne::create([
            'exploitation_id' => $c['exploitation']->id,
            'parcelle_id'     => $c['parcelle']->id,
            'variete_id'      => $c['variete']->id,
            'nom'             => 'Campagne',
            'date_debut'      => now()->subDays(30)->toDateString(),
            'date_fin_prevue' => now()->addDays(60)->toDateString(),
            'statut'          => StatutCampagne::Active,
            'budget_eau_m3'   => 500,
        ]);

        $this->actingAs($c['responsable'])
            ->patch("/campagnes/{$campagne->id}/cloturer")
            ->assertRedirect();

        $campagne->refresh();
        $this->assertSame(StatutCampagne::Terminee, $campagne->statut);
        $this->assertNotNull($campagne->date_fin_reelle);
    }
}