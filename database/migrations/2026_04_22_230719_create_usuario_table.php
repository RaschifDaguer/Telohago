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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('id_usuario', true);
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('correo')->unique('correo');
            $table->string('contrasena');
            $table->string('telefono', 20)->nullable();
            $table->text('direccion')->nullable();
            $table->string('zona', 100)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('foto_perfil')->nullable();
            $table->boolean('es_cliente')->nullable()->default(true);
            $table->boolean('es_trabajador')->nullable()->default(false);
            $table->boolean('es_admin')->nullable()->default(false);
            $table->enum('estado', ['activo', 'suspendido'])->nullable()->default('activo');
            $table->dateTime('fecha_registro')->nullable()->useCurrent();
            $table->dateTime('ultimo_login')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
