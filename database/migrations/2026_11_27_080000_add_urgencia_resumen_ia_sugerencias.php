<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ia_sugerencias', function (Blueprint $table) {
            $table->string('urgencia', 10)->nullable();
            $table->string('motivo_urgencia')->nullable();
            $table->text('resumen')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ia_sugerencias', function (Blueprint $table) {
            $table->dropColumn(['urgencia', 'motivo_urgencia', 'resumen']);
        });
    }
};