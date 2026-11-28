<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->tinyInteger('sens')->default(1)->after('type');
        });

        // CHECK : sens doit être 1 ou -1 (accepté par MariaDB, appliqué par MySQL 8)
        DB::statement('ALTER TABLE mouvements_stock ADD CONSTRAINT chk_mvt_sens CHECK (sens IN (1, -1))');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE mouvements_stock DROP CONSTRAINT chk_mvt_sens');
        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->dropColumn('sens');
        });
    }
};