<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class IsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_utilisateur_a_recoit_404_sur_parcelle_de_b(): void
    {
        $exploitationA = Exploitation::factory()->create();
        $exploitationB = Exploitation::factory()->create();

        $userA = User::factory()->responsable()->create([
            'exploitation_id' => $exploitationA->id,
            'actif'           => true,
        ]);

        $parcelleB = Parcelle::create([
            'exploitation_id' => $exploitationB->id,
            'code'            => 'PB1',
            'nom'             => 'Parcelle B',
            'superficie_ha'   => 2.0,
            'etat'            => 'active',
        ]);

        $this->actingAs($userA)
            ->get("/parcelles/{$parcelleB->id}")
            ->assertStatus(404);
    }

    public function test_modele_parcelle_ne_renvoie_que_les_lignes_de_a(): void
    {
        $exploitationA = Exploitation::factory()->create();
        $exploitationB = Exploitation::factory()->create();

        $userA = User::factory()->responsable()->create([
            'exploitation_id' => $exploitationA->id,
            'actif'           => true,
        ]);

        Parcelle::create([
            'exploitation_id' => $exploitationA->id,
            'code' => 'PA1', 'nom' => 'A1', 'superficie_ha' => 1, 'etat' => 'active',
        ]);
        Parcelle::create([
            'exploitation_id' => $exploitationB->id,
            'code' => 'PB1', 'nom' => 'B1', 'superficie_ha' => 1, 'etat' => 'active',
        ]);

        $this->actingAs($userA);

        $this->assertSame(1, Parcelle::count());
        $this->assertSame('PA1', Parcelle::first()->code);
    }

    public function test_exploitation_id_est_rempli_a_la_creation(): void
    {
        $exploitation = Exploitation::factory()->create();
        $user = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($user);

        $parcelle = Parcelle::create([
            'code' => 'PA2', 'nom' => 'A2', 'superficie_ha' => 1, 'etat' => 'active',
        ]);

        $this->assertSame($exploitation->id, $parcelle->exploitation_id);
    }

    public function test_administrateur_voit_zero_ligne(): void
    {
        $exploitation = Exploitation::factory()->create();
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        Parcelle::create([
            'exploitation_id' => $exploitation->id,
            'code' => 'PX', 'nom' => 'X', 'superficie_ha' => 1, 'etat' => 'active',
        ]);

        $this->actingAs($admin);

        $this->assertSame(0, Parcelle::count());
    }

    public function test_sans_utilisateur_connecte_aucun_filtre(): void
    {
        $exploitationA = Exploitation::factory()->create();
        $exploitationB = Exploitation::factory()->create();

        Parcelle::create([
            'exploitation_id' => $exploitationA->id,
            'code' => 'PA', 'nom' => 'A', 'superficie_ha' => 1, 'etat' => 'active',
        ]);
        Parcelle::create([
            'exploitation_id' => $exploitationB->id,
            'code' => 'PB', 'nom' => 'B', 'superficie_ha' => 1, 'etat' => 'active',
        ]);

        Auth::logout();

        $this->assertSame(2, Parcelle::count());
    }
}