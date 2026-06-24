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
        Schema::create('resena', function (Blueprint $table) {
            $table->integer('id_resena', true);
            $table->integer('id_solicitud')->unique('id_solicitud');
            $table->integer('id_cliente')->index('id_cliente');
            $table->integer('id_trabajador')->index('id_trabajador');
            $table->integer('puntuacion')->nullable();
            $table->text('comentario')->nullable();
            $table->text('respuesta')->nullable();
            $table->dateTime('fecha')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resena');
    }
};
