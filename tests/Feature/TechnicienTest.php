<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TechnicienTest extends TestCase
{
    use RefreshDatabase;

    public function test_responsable_cree_un_technicien_dans_son_exploitation(): void
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $response = $this->actingAs($responsable)->post('/responsable/techniciens', [
            'nom'      => 'Nouveau Technicien',
            'email'    => 'nouveau@test.mg',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/responsable/techniciens');

        $this->assertDatabaseHas('users', [
            'email'           => 'nouveau@test.mg',
            'role'            => 'technicien',
            'exploitation_id' => $exploitation->id,
        ]);
    }

    public function test_responsable_ne_voit_que_ses_techniciens(): void
    {
        $exploitationA = Exploitation::factory()->create();
        $exploitationB = Exploitation::factory()->create();

        $responsableA = User::factory()->responsable()->create([
            'exploitation_id' => $exploitationA->id,
            'actif'           => true,
        ]);

        User::factory()->technicien()->create([
            'exploitation_id' => $exploitationA->id,
            'email'           => 'tech-a@test.mg',
            'actif'           => true,
        ]);
        User::factory()->technicien()->create([
            'exploitation_id' => $exploitationB->id,
            'email'           => 'tech-b@test.mg',
            'actif'           => true,
        ]);

        $response = $this->actingAs($responsableA)->get('/responsable/techniciens');

        $response->assertStatus(200);
        $response->assertSee('tech-a@test.mg');
        $response->assertDontSee('tech-b@test.mg');
    }

    public function test_responsable_ne_peut_pas_modifier_un_technicien_d_une_autre_exploitation(): void
    {
        $exploitationA = Exploitation::factory()->create();
        $exploitationB = Exploitation::factory()->create();

        $responsableA = User::factory()->responsable()->create([
            'exploitation_id' => $exploitationA->id,
            'actif'           => true,
        ]);

        $technicienB = User::factory()->technicien()->create([
            'exploitation_id' => $exploitationB->id,
            'actif'           => true,
        ]);

        $this->actingAs($responsableA)
            ->get("/responsable/techniciens/{$technicienB->id}/modifier")
            ->assertStatus(403);
    }

    public function test_technicien_recoit_403_sur_la_gestion_des_techniciens(): void
    {
        $exploitation = Exploitation::factory()->create();
        $technicien = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($technicien)
            ->get('/responsable/techniciens')
            ->assertStatus(403);
    }
}