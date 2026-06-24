<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            $table->decimal('puntuacion_promedio', 3, 2)->default(0)->after('estado');
            $table->integer('total_resenas')->default(0)->after('puntuacion_promedio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            $table->dropColumn('puntuacion_promedio');
            $table->dropColumn('total_resenas');
        });
    }
};
