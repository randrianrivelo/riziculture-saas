<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_creation_exploitation_avec_responsable_tout_ou_rien(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $response = $this->actingAs($admin)->post('/admin/exploitations', [
            'nom'                  => 'Nouvelle exploitation',
            'localisation'         => 'Analamanga',
            'superficie_ha'        => 10,
            'responsable_nom'      => 'Responsable Test',
            'responsable_email'    => 'resp@test.mg',
            'responsable_password' => 'password123',
        ]);

        $response->assertRedirect('/admin/exploitations');

        $this->assertDatabaseHas('exploitations', ['nom' => 'Nouvelle exploitation']);
        $this->assertDatabaseHas('users', [
            'email' => 'resp@test.mg',
            'role'  => Role::Responsable->value,
        ]);

        // Le responsable est rattaché à l'exploitation créée
        $exploitation = Exploitation::where('nom', 'Nouvelle exploitation')->first();
        $responsable = User::where('email', 'resp@test.mg')->first();
        $this->assertSame($exploitation->id, $responsable->exploitation_id);
    }

    public function test_echec_creation_responsable_annule_exploitation(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        // Email du responsable déjà pris → la transaction doit annuler la création de l'exploitation
        User::factory()->create(['email' => 'deja@test.mg']);

        $response = $this->actingAs($admin)->post('/admin/exploitations', [
            'nom'                  => 'Exploitation fantôme',
            'localisation'         => 'Analamanga',
            'superficie_ha'        => 10,
            'responsable_nom'      => 'Doublon',
            'responsable_email'    => 'deja@test.mg',
            'responsable_password' => 'password123',
        ]);

        $response->assertSessionHasErrors('responsable_email');
        $this->assertDatabaseMissing('exploitations', ['nom' => 'Exploitation fantôme']);
    }

    public function test_changement_de_role(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);
        $exploitation = Exploitation::factory()->create();
        $user = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/utilisateurs/{$user->id}/role", ['role' => 'responsable'])
            ->assertRedirect();

        $this->assertSame(Role::Responsable, $user->fresh()->role);
    }

    public function test_desactivation_de_compte(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);
        $exploitation = Exploitation::factory()->create();
        $user = User::factory()->technicien()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/utilisateurs/{$user->id}/actif")
            ->assertRedirect();

        $this->assertFalse($user->fresh()->actif);
    }

    public function test_auto_desactivation_interdite(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $this->actingAs($admin)
            ->patch("/admin/utilisateurs/{$admin->id}/actif");

        $this->assertTrue($admin->fresh()->actif);
    }

    public function test_auto_modification_role_interdite(): void
    {
        $admin = User::factory()->administrateur()->create(['actif' => true]);

        $this->actingAs($admin)
            ->patch("/admin/utilisateurs/{$admin->id}/role", ['role' => 'responsable']);

        $this->assertSame(Role::Administrateur, $admin->fresh()->role);
    }
}