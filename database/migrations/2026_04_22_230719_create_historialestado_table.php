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
        Schema::create('historialestado', function (Blueprint $table) {
            $table->integer('id_historial', true);
            $table->integer('id_solicitud')->index('id_solicitud');
            $table->enum('estado', ['pendiente', 'aceptado', 'en_proceso', 'finalizado', 'cancelado'])->nullable();
            $table->dateTime('fecha')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historialestado');
    }
};
