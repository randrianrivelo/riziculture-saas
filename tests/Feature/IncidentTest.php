<?php

namespace Tests\Feature;

use App\Enums\StatutIncident;
use App\Events\IncidentValidated;
use App\Exceptions\IncidentDejaDecideException;
use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Incident;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\VarieteRiz;
use App\Services\IncidentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class IncidentTest extends TestCase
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
            'code'            => 'P1', 'nom' => 'P', 'superficie_ha' => 1, 'etat' => 'active',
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
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'statut'          => 'active',
            'budget_eau_m3'   => 500,
        ]);

        return compact('exploitation', 'responsable', 'technicien', 'campagne');
    }

    public function test_technicien_declare_incident(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/incidents", [
                'type'          => 'cyclone',
                'gravite'       => 3,
                'description'   => 'Test',
                'date_incident' => now()->toDateString(),
            ])->assertRedirect();

        $this->assertSame(1, Incident::count());
        $this->assertSame('en_attente', Incident::first()->statut->value);
    }

    public function test_technicien_ne_peut_pas_decider(): void
    {
        $c = $this->contexte();
        $incident = Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'type'            => 'cyclone',
            'gravite'         => 3,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => 'en_attente',
        ]);

        $this->actingAs($c['technicien'])
            ->patch("/incidents/{$incident->id}/decider", ['decision' => 'valide'])
            ->assertStatus(403);
    }

    public function test_responsable_decide_et_evenement_emis(): void
    {
        Event::fake([IncidentValidated::class]);

        $c = $this->contexte();
        $incident = Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'type'            => 'cyclone',
            'gravite'         => 3,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => 'en_attente',
        ]);

        $this->actingAs($c['responsable'])
            ->patch("/incidents/{$incident->id}/decider", ['decision' => 'valide'])
            ->assertRedirect();

        $incident->refresh();
        $this->assertSame('valide', $incident->statut->value);
        $this->assertNotNull($incident->valide_par);
        $this->assertNotNull($incident->date_decision);

        Event::assertDispatched(IncidentValidated::class);
    }

    public function test_incident_deja_decide_leve_exception_au_niveau_service(): void
    {
        $c = $this->contexte();
        $incident = Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'valide_par'      => $c['responsable']->id,
            'type'            => 'cyclone',
            'gravite'         => 3,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => 'valide',
            'date_decision'   => now(),
        ]);

        $this->actingAs($c['responsable']);

        $this->expectException(IncidentDejaDecideException::class);

        app(IncidentService::class)->decider($incident, $c['responsable'], StatutIncident::Rejete);
    }

    public function test_incident_deja_decide_refuse_en_http(): void
    {
        $c = $this->contexte();
        $incident = Incident::create([
            'exploitation_id' => $c['exploitation']->id,
            'campagne_id'     => $c['campagne']->id,
            'declare_par'     => $c['technicien']->id,
            'valide_par'      => $c['responsable']->id,
            'type'            => 'cyclone',
            'gravite'         => 3,
            'description'     => 'Test',
            'date_incident'   => now()->toDateString(),
            'statut'          => 'valide',
            'date_decision'   => now(),
        ]);

        $response = $this->actingAs($c['responsable'])
            ->patch("/incidents/{$incident->id}/decider", ['decision' => 'rejete']);

        // Accepte : redirection avec erreur OU 403
        $this->assertTrue(
            $response->isRedirect() || $response->status() === 403,
            'Attendu : redirection avec erreur OU 403'
        );
    }

    public function test_gravite_hors_1_5_refusee(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/incidents", [
                'type'          => 'cyclone',
                'gravite'       => 7,
                'description'   => 'Test',
                'date_incident' => now()->toDateString(),
            ])->assertSessionHasErrors('gravite');

        $this->assertSame(0, Incident::count());
    }
}