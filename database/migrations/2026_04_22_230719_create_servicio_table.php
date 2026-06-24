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
        Schema::create('servicio', function (Blueprint $table) {
            $table->integer('id_servicio', true);
            $table->integer('id_usuario')->index('id_usuario');
            $table->integer('id_categoria')->index('id_categoria');
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_min', 10)->nullable();
            $table->decimal('precio_max', 10)->nullable();
            $table->string('zona_servicio', 100)->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->nullable()->default('activo');
            $table->dateTime('fecha_creacion')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicio');
    }
};
