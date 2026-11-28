<?php

namespace Tests\Feature;

use App\Models\Exploitation;
use App\Models\TransactionFinanciere;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceTest extends TestCase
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

        return compact('exploitation', 'responsable', 'technicien');
    }

    public function test_depense_enregistree(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        app(FinanceService::class)->enregistrer($c['responsable'], [
            'type'           => 'depense',
            'categorie'      => 'intrants',
            'montant'        => 1000,
            'date_operation' => now()->toDateString(),
        ]);

        $this->assertSame(1, TransactionFinanciere::count());
        $this->assertSame('1000.00', TransactionFinanciere::first()->montant);
    }

    public function test_note_confidentielle_chiffree(): void
    {
        $c = $this->contexte();
        $this->actingAs($c['responsable']);

        $t = app(FinanceService::class)->enregistrer($c['responsable'], [
            'type'                => 'depense',
            'categorie'           => 'intrants',
            'montant'             => 500,
            'note_confidentielle' => 'Note secrète',
            'date_operation'      => now()->toDateString(),
        ]);

        // Le cast 'encrypted' déchiffre à la lecture, mais en base c'est chiffré
        $brut = \Illuminate\Support\Facades\DB::table('transactions_financieres')
            ->where('id', $t->id)
            ->value('note_confidentielle');

        $this->assertNotSame('Note secrète', $brut);
        $this->assertSame('Note secrète', $t->fresh()->note_confidentielle);
    }

    public function test_technicien_recoit_403_sur_finances(): void
    {
        $c = $this->contexte();

        $this->actingAs($c['technicien'])
            ->get('/finances')
            ->assertStatus(403);
    }
}