<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 5. parcelles
        Schema::create('parcelles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('code');
            $table->string('nom');
            $table->decimal('superficie_ha', 10, 2);
            $table->string('localisation')->nullable();
            $table->string('etat')->default('active');
            $table->timestamps();
            $table->unique(['exploitation_id', 'code']);
            $table->index('exploitation_id');
        });

        // 6. campagnes — colonne générée stockée garantit 1 campagne active / parcelle
        Schema::create('campagnes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('parcelle_id')->constrained('parcelles')->restrictOnDelete();
            $table->foreignId('variete_id')->constrained('varietes_riz')->restrictOnDelete();
            $table->string('nom');
            $table->date('date_debut');
            $table->date('date_fin_prevue');
            $table->date('date_fin_reelle')->nullable();
            $table->string('statut')->default('active');
            $table->decimal('budget_eau_m3', 12, 2);
            $table->unsignedBigInteger('parcelle_active_id')->nullable()->storedAs(
                "IF(statut = 'active', parcelle_id, NULL)"
            );
            $table->unique('parcelle_active_id');
            $table->timestamps();
            $table->index('exploitation_id');
            $table->index('statut');
        });

        // 7. irrigations
        Schema::create('irrigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('volume_m3', 12, 2);
            $table->date('date_irrigation');
            $table->text('observation')->nullable();
            $table->timestamps();
            $table->index('exploitation_id');
        });

        // 8. intrants
        Schema::create('intrants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom');
            $table->string('type');
            $table->string('unite');
            $table->decimal('stock_actuel', 12, 3)->default(0);
            $table->decimal('seuil_critique', 12, 3)->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->unique(['exploitation_id', 'nom']);
            $table->index('exploitation_id');
        });

        // 9. mouvements_stock (created_at seul, jamais modifié)
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('intrant_id')->constrained('intrants')->restrictOnDelete();
            $table->foreignId('campagne_id')->nullable()->constrained('campagnes')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('type');
            $table->decimal('quantite', 12, 3);
            $table->string('motif')->nullable();
            $table->date('date_mouvement');
            $table->timestamp('created_at')->useCurrent();
            $table->index('exploitation_id');
        });

        // 10. activites
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('type');
            $table->text('description');
            $table->decimal('cout', 12, 2)->default(0);
            $table->date('date_activite');
            $table->timestamps();
            $table->index('exploitation_id');
        });

        // 11. recoltes
        Schema::create('recoltes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('quantite_kg', 12, 2);
            $table->date('date_recolte');
            $table->string('qualite')->nullable();
            $table->timestamps();
            $table->index('exploitation_id');
        });

        // 12. transactions_financieres
        Schema::create('transactions_financieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->nullable()->constrained('campagnes')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('type');
            $table->string('categorie');
            $table->decimal('montant', 14, 2);
            $table->text('note_confidentielle')->nullable(); // chiffrée via cast
            $table->date('date_operation');
            $table->timestamps();
            $table->index('exploitation_id');
        });

        // 13. incidents
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes')->cascadeOnDelete();
            $table->foreignId('declare_par')->constrained('users')->restrictOnDelete();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type');
            $table->unsignedTinyInteger('gravite');
            $table->text('description');
            $table->date('date_incident');
            $table->string('statut')->default('en_attente');
            $table->dateTime('date_decision')->nullable();
            $table->timestamps();
            $table->index('exploitation_id');
            $table->index('statut');
        });

        // 14. meteo_releves
        Schema::create('meteo_releves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->date('date_releve');
            $table->decimal('temperature_moy', 5, 2)->nullable();
            $table->decimal('pluie_mm', 7, 2)->nullable();
            $table->string('source');
            $table->timestamps();
            $table->unique(['exploitation_id', 'date_releve']);
        });

        // 15. predictions
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes')->cascadeOnDelete();
            $table->decimal('valeur', 10, 2);
            $table->decimal('borne_basse', 10, 2);
            $table->decimal('borne_haute', 10, 2);
            $table->string('version_modele', 30);
            $table->unsignedSmallInteger('nb_campagnes');
            $table->boolean('incidents_integres');
            $table->decimal('lambda', 10, 4)->nullable();
            $table->json('metriques')->nullable();
            $table->timestamps();
            $table->index('exploitation_id');
        });

        // 16. journal_audit (created_at seul, immuable)
        Schema::create('journal_audit', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exploitation_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action');
            $table->string('entite_type')->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->string('resultat');
            $table->json('donnees')->nullable();
            $table->char('empreinte_precedente', 64);
            $table->char('empreinte', 64);
            $table->dateTime('created_at')->useCurrent();
            $table->index('exploitation_id');
            $table->index('action');
        });

        // Contraintes CHECK — secondes barrières.
        // NOTE MariaDB 10.4 : acceptées mais NON appliquées. Sur MySQL 8.0.16+ elles le sont.
        // La règle principale reste dans les Services (testés).
        DB::statement('ALTER TABLE intrants ADD CONSTRAINT chk_intrants_stock_positif CHECK (stock_actuel >= 0)');
        DB::statement('ALTER TABLE mouvements_stock ADD CONSTRAINT chk_mvt_quantite_stricte CHECK (quantite > 0)');
        DB::statement('ALTER TABLE irrigations ADD CONSTRAINT chk_irrig_volume_positif CHECK (volume_m3 > 0)');
        DB::statement('ALTER TABLE campagnes ADD CONSTRAINT chk_campagne_budget_positif CHECK (budget_eau_m3 > 0)');
        DB::statement('ALTER TABLE transactions_financieres ADD CONSTRAINT chk_tx_montant_positif CHECK (montant > 0)');
        DB::statement('ALTER TABLE incidents ADD CONSTRAINT chk_incident_gravite CHECK (gravite BETWEEN 1 AND 5)');
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_audit');
        Schema::dropIfExists('predictions');
        Schema::dropIfExists('meteo_releves');
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('transactions_financieres');
        Schema::dropIfExists('recoltes');
        Schema::dropIfExists('activites');
        Schema::dropIfExists('mouvements_stock');
        Schema::dropIfExists('intrants');
        Schema::dropIfExists('irrigations');
        Schema::dropIfExists('campagnes');
        Schema::dropIfExists('parcelles');
    }
};