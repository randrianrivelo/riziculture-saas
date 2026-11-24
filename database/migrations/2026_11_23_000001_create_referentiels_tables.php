<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 3. varietes_riz (globale — pas de exploitation_id)
        Schema::create('varietes_riz', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->unsignedSmallInteger('cycle_jours');
            $table->decimal('rendement_reference', 8, 2)->nullable();
            $table->string('source'); // obligatoire, traçabilité
            $table->boolean('archive')->default(false);
            $table->timestamps();
        });

        // 4. calendriers_culturaux (globale)
        Schema::create('calendriers_culturaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variete_id')->constrained('varietes_riz')->cascadeOnDelete();
            $table->string('etape');
            $table->unsignedSmallInteger('jour_debut');
            $table->unsignedSmallInteger('jour_fin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendriers_culturaux');
        Schema::dropIfExists('varietes_riz');
    }
};