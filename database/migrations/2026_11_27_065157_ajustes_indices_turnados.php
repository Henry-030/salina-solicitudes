<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnados', function (Blueprint $table) {
            $table->index(['estado', 'fecha_limite'], 'turnados_estado_fecha_limite_idx');
        });
    }

    public function down(): void
    {
        Schema::table('turnados', function (Blueprint $table) {
            $table->dropIndex('turnados_estado_fecha_limite_idx');
        });
    }
};
