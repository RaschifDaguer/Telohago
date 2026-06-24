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
        Schema::create('reporte', function (Blueprint $table) {
            $table->integer('id_reporte', true);
            $table->integer('id_usuario_reportado')->index('id_usuario_reportado');
            $table->integer('id_usuario_reporta')->index('id_usuario_reporta');
            $table->text('motivo')->nullable();
            $table->enum('estado', ['pendiente', 'revisado', 'rechazado'])->nullable()->default('pendiente');
            $table->dateTime('fecha')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte');
    }
};
