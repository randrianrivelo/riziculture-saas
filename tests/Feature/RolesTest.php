<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\Parcelle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_responsable_recoit_403_sur_pages_admin(): void
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($responsable)->get('/admin/exploitations')->assertStatus(403);
        $this->actingAs($responsable)->get('/admin/utilisateurs')->assertStatus(403);
    }

    public function test_technicien_recoit_403_sur_pages_admin(): void
    {
        $exploitation = Exploitation::factory()->create();
        $technicien = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($technicien)->get('/admin/exploitations')->assertStatus(403);
    }

    public function test_administrateur_recoit_403_sur_parcelles(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);
        $exploitation = Exploitation::factory()->create();
        $parcelle = Parcelle::create([
            'exploitation_id' => $exploitation->id,
            'code'            => 'P1',
            'nom'             => 'Parcelle test',
            'superficie_ha'   => 1.5,
            'etat'            => 'active',
        ]);

        $this->actingAs($admin)
            ->get("/parcelles/{$parcelle->id}")
            ->assertStatus(404);
    }
}