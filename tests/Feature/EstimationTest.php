<?php

namespace Tests\Feature;

use App\Enums\StatutIncident;
use App\Enums\TypeIncident;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Incident;
use App\Models\Irrigation;
use App\Models\Parcelle;
use App\Models\Prediction;
use App\Models\Recolte;
use App\Models\User;
use App\Models\VarieteRiz;
use App\Services\EstimationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstimationTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(): array
    {
        $exploitation = Exploitation::factory()->create();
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
            'code' => 'P1', 'nom' => 'Parcelle', 'superficie_ha' => 2.0, 'etat' => 'active',
        ]);
        $variete = VarieteRiz::create([
            'nom' => 'X265', 'cycle_jours' => 120, 'rendement_reference' => 4.50,
            'source' => 'TEST', 'archive' => false,
        ]);
        $campagne = Campagne::create([
            'exploitation_id' => $exploitation->id,
            'parcelle_id'     => $parcelle->id,
            'variete_id'      => $variete->id,
            'nom'             => 'C1',
            'date_debut'      => now()->subDays(60)->toDateString(),
            'date_fin_prevue' => now()->addDays(60)->toDateString(),
            'statut'          => 'active',
            'budget_eau_m3'   => 1000,
        ]);

        return compact('exploitation', 'responsable', 'technicien', 'parcelle', 'variete', 'campagne');
    }

    public function test_estimation_cree_une_prediction(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        $prediction = app(EstimationService::class)->estimer($c['campagne']);

        $this->assertInstanceOf(Prediction::class, $prediction);
        $this->assertSame($c['campagne']->id, $prediction->campagne_id);
        $this->assertSame('v1.0-8var', $prediction->version_modele);
        $this->assertSame(1, Prediction::count());
    }

    public function test_estimation_utilise_les_8_variables(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        Irrigation::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'user_id'         => $c['technicien']->id,
            'volume_m3'       => 500,
            'date_irrigation' => now()->toDateString(),
        ]);
        Recolte::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'user_id'         => $c['technicien']->id,
            'quantite_kg'     => 1000,
            'date_recolte'    => now()->toDateString(),
        ]);
        Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'valide_par'      => $c['responsable']->id,
            'type'            => TypeIncident::Cyclone,
            'gravite'         => 4,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => StatutIncident::Valide,
            'date_decision'   => now(),
        ]);
        Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'valide_par'      => $c['responsable']->id,
            'type'            => TypeIncident::Pyriculariose,
            'gravite'         => 2,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => StatutIncident::Valide,
            'date_decision'   => now(),
        ]);

        $prediction = app(EstimationService::class)->estimer($c['campagne']->fresh());

        $this->assertSame(2, $prediction->metriques['nb_incidents_valides']);
        $this->assertSame(3.0, (float) $prediction->metriques['gravite_moyenne']);
        $this->assertSame('500.00', $prediction->metriques['eau_utilisee']);
        $this->assertSame('1000.00', $prediction->metriques['total_recolte_kg']);
        $this->assertSame('0.5000', $prediction->metriques['facteur_eau']);
        $this->assertSame('0.7000', $prediction->metriques['facteur_incidents']);
    }

    public function test_bornes_encadrent_la_valeur(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        $prediction = app(EstimationService::class)->estimer($c['campagne']);

        $this->assertTrue(bccomp($prediction->borne_basse, $prediction->valeur, 2) <= 0);
        $this->assertTrue(bccomp($prediction->borne_haute, $prediction->valeur, 2) >= 0);
    }

    public function test_seuil_n_12_rend_l_estimation_fiable(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        for ($i = 1; $i <= 12; $i++) {
            Campagne::create([
                'exploitation_id' => $c['exploitation']->id,
                'parcelle_id'     => $c['parcelle']->id,
                'variete_id'      => $c['variete']->id,
                'nom'             => 'Terminee ' . $i,
                'date_debut'      => now()->subDays(150)->toDateString(),
                'date_fin_prevue' => now()->subDays(30)->toDateString(),
                'date_fin_reelle' => now()->subDays(25)->toDateString(),
                'statut'          => 'terminee',
                'budget_eau_m3'   => 500,
            ]);
        }

        $prediction = app(EstimationService::class)->estimer($c['campagne']->fresh());

        $this->assertSame(12, $prediction->nb_campagnes);
        $this->assertTrue($prediction->metriques['fiable']);
    }

    public function test_incident_valide_cree_une_prediction_supplementaire(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        $incident = Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'type'            => TypeIncident::Cyclone,
            'gravite'         => 5,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => StatutIncident::EnAttente,
        ]);

        $avant = Prediction::count();

        app(\App\Services\IncidentService::class)->decider(
            $incident->fresh(),
            $c['responsable']->fresh(),
            StatutIncident::Valide
        );

        $this->assertGreaterThan($avant, Prediction::count(), 'La validation doit créer au moins une prédiction');
    }

    public function test_technicien_recoit_403_sur_recalcul(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/estimation/recalculer")
            ->assertStatus(403);
    }

    public function test_admin_recoit_404_sur_estimation(): void
    {
        $c = $this->contexte();
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $this->actingAs($admin)
            ->get("/campagnes/{$c['campagne']->id}/estimation")
            ->assertStatus(404);
    }
}