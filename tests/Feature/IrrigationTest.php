<?php

namespace Tests\Feature;

use App\Models\Campagne;
use App\Models\Exploitation;
use App\Models\Irrigation;
use App\Models\Parcelle;
use App\Models\User;
use App\Models\VarieteRiz;
use App\Services\IrrigationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IrrigationTest extends TestCase
{
    use RefreshDatabase;

    private function contexte(string $budget = '100.00', string $statut = 'active'): array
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
            'code'            => 'P1',
            'nom'             => 'Parcelle',
            'superficie_ha'   => 1,
            'etat'            => 'active',
        ]);
        $variete = VarieteRiz::create([
            'nom' => 'X265', 'cycle_jours' => 120, 'rendement_reference' => 4,
            'source' => 'TEST', 'archive' => false,
        ]);
        $campagne = Campagne::create([
            'exploitation_id' => $exploitation->id,
            'parcelle_id'     => $parcelle->id,
            'variete_id'      => $variete->id,
            'nom'             => 'Campagne',
            'date_debut'      => now()->toDateString(),
            'date_fin_prevue' => now()->addDays(90)->toDateString(),
            'statut'          => $statut,
            'budget_eau_m3'   => $budget,
        ]);

        return compact('exploitation', 'responsable', 'technicien', 'campagne');
    }

    public function test_irrigation_sous_budget_acceptee(): void
    {
        $c = $this->contexte('100.00');

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/irrigations", [
                'volume_m3'       => 50,
                'date_irrigation' => now()->toDateString(),
            ])->assertRedirect();

        $this->assertSame('50.00', $c['campagne']->fresh()->irrigations()->sum('volume_m3'));
    }

    public function test_irrigation_depassant_le_budget_refusee_et_rien_ecrit(): void
    {
        $c = $this->contexte('100.00');

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/irrigations", [
                'volume_m3'       => 150,
                'date_irrigation' => now()->toDateString(),
            ])->assertSessionHasErrors('volume_m3');

        $this->assertSame(0, Irrigation::count());
    }

    public function test_irrigation_egale_au_restant_acceptee(): void
    {
        $c = $this->contexte('100.00');

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/irrigations", [
                'volume_m3'       => 100,
                'date_irrigation' => now()->toDateString(),
            ])->assertRedirect();

        $this->assertSame(1, Irrigation::count());
    }

    public function test_requete_sql_contient_for_update(): void
    {
        $c = $this->contexte('100.00');
        $requetes = [];

        DB::listen(function ($q) use (&$requetes) {
            if (str_contains($q->sql, 'campagnes')) {
                $requetes[] = $q->sql;
            }
        });

        $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/irrigations", [
                'volume_m3'       => 10,
                'date_irrigation' => now()->toDateString(),
            ]);

        $aForUpdate = collect($requetes)->contains(fn ($sql) => str_contains(strtolower($sql), 'for update'));
        $this->assertTrue($aForUpdate, 'La requête lockForUpdate n\'a pas été détectée');
    }

    public function test_campagne_cloturee_leve_exception_au_niveau_service(): void
    {
        $c = $this->contexte('100.00', 'terminee');

        $this->actingAs($c['technicien']);

        $this->expectException(\InvalidArgumentException::class);

        app(IrrigationService::class)->enregistrer(
            $c['campagne'],
            '10',
            now()->toDateString(),
            $c['technicien']
        );
    }

    public function test_campagne_cloturee_refusee_en_http(): void
    {
        $c = $this->contexte('100.00', 'terminee');

        $response = $this->actingAs($c['technicien'])
            ->post("/campagnes/{$c['campagne']->id}/irrigations", [
                'volume_m3'       => 10,
                'date_irrigation' => now()->toDateString(),
            ]);

        // Accepte : redirection avec erreur OU 403
        $this->assertTrue(
            $response->isRedirect() || $response->status() === 403,
            'Attendu : redirection avec erreur OU 403'
        );

        // Dans tous les cas, rien ne doit être écrit
        $this->assertSame(0, Irrigation::count());
    }
}