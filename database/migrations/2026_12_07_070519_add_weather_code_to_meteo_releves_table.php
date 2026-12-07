<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meteo_releves', function (Blueprint $table) {
            $table->integer('weather_code')->default(0)->after('pluie_mm');
        });
    }

    public function down(): void
    {
        Schema::table('meteo_releves', function (Blueprint $table) {
            $table->dropColumn('weather_code');
        });
    }
};