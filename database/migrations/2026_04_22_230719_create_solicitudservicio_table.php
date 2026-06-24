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
        Schema::create('solicitudservicio', function (Blueprint $table) {
            $table->integer('id_solicitud', true);
            $table->integer('id_cliente')->index('id_cliente');
            $table->integer('id_servicio')->index('id_servicio');
            $table->dateTime('fecha_solicitud')->nullable()->useCurrent();
            $table->enum('estado', ['pendiente', 'aceptado', 'en_proceso', 'finalizado', 'cancelado'])->nullable()->default('pendiente');
            $table->text('direccion_trabajo')->nullable();
            $table->text('descripcion_extra')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudservicio');
    }
};
