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
        Schema::table('historialestado', function (Blueprint $table) {
            $table->foreign(['id_solicitud'], 'historialestado_ibfk_1')->references(['id_solicitud'])->on('solicitudservicio')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historialestado', function (Blueprint $table) {
            $table->dropForeign('historialestado_ibfk_1');
        });
    }
};
