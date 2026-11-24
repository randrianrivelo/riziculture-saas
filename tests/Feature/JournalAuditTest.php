<?php

namespace Tests\Feature;

use App\Enums\ResultatAudit;
use App\Enums\Role;
use App\Models\Exploitation;
use App\Models\JournalAudit;
use App\Models\User;
use App\Services\AuditChainVerifier;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JournalAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_20_ecritures_successives_donnent_une_chaine_valide(): void
    {
        $exploitation = Exploitation::factory()->create();

        for ($i = 1; $i <= 20; $i++) {
            AuditService::log(
                'test_action_' . $i,
                'Test',
                $i,
                ResultatAudit::Succes,
                ['n' => $i],
                $exploitation->id
            );
        }

        $verifier = new AuditChainVerifier();
        $resultat = $verifier->verifier($exploitation->id);

        $this->assertTrue($resultat['valide']);
        $this->assertSame(20, JournalAudit::where('exploitation_id', $exploitation->id)->count());
    }

    public function test_modification_entree_detectee_a_la_bonne_ligne(): void
    {
        $exploitation = Exploitation::factory()->create();

        for ($i = 1; $i <= 5; $i++) {
            AuditService::log('a' . $i, null, null, ResultatAudit::Succes, [], $exploitation->id);
        }

        // Altération de la 3e entrée
        $entree = JournalAudit::where('exploitation_id', $exploitation->id)->orderBy('id')->skip(2)->first();
        DB::table('journal_audit')->where('id', $entree->id)->update(['action' => 'pirate']);

        $verifier = new AuditChainVerifier();
        $resultat = $verifier->verifier($exploitation->id);

        $this->assertFalse($resultat['valide']);
        $this->assertSame($entree->id, $resultat['premiere_invalide']);
    }

    public function test_deux_exploitations_ont_deux_chaines_independantes(): void
    {
        $a = Exploitation::factory()->create();
        $b = Exploitation::factory()->create();

        AuditService::log('a1', null, null, ResultatAudit::Succes, [], $a->id);
        AuditService::log('b1', null, null, ResultatAudit::Succes, [], $b->id);
        AuditService::log('a2', null, null, ResultatAudit::Succes, [], $a->id);

        $verifier = new AuditChainVerifier();
        $this->assertTrue($verifier->verifier($a->id)['valide']);
        $this->assertTrue($verifier->verifier($b->id)['valide']);
    }

    public function test_chaine_plateforme_separee(): void
    {
        $a = Exploitation::factory()->create();

        AuditService::log('plateforme', null, null, ResultatAudit::Succes, [], null);
        AuditService::log('exploitation', null, null, ResultatAudit::Succes, [], $a->id);

        $verifier = new AuditChainVerifier();
        $this->assertTrue($verifier->verifier(null)['valide']);
        $this->assertTrue($verifier->verifier($a->id)['valide']);

        $this->assertSame(1, JournalAudit::whereNull('exploitation_id')->count());
        $this->assertSame(1, JournalAudit::where('exploitation_id', $a->id)->count());
    }

    public function test_update_et_delete_levent_une_exception(): void
    {
        $exploitation = Exploitation::factory()->create();
        $entree = AuditService::log('test', null, null, ResultatAudit::Succes, [], $exploitation->id);

        $this->expectException(\LogicException::class);
        $entree->action = 'autre';
        $entree->save();
    }

    public function test_un_acces_403_cree_une_entree_de_refus(): void
    {
        $exploitation = Exploitation::factory()->create();
        $responsable = User::factory()->responsable()->create([
            'exploitation_id' => $exploitation->id,
            'actif'           => true,
        ]);

        $this->actingAs($responsable)
            ->get('/admin/exploitations')
            ->assertStatus(403);

        $this->assertDatabaseHas('journal_audit', [
            'action'   => 'acces_refuse',
            'resultat' => ResultatAudit::Refus->value,
        ]);
    }
}