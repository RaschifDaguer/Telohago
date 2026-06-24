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
        Schema::create('mensaje', function (Blueprint $table) {
            $table->integer('id_mensaje', true);
            $table->integer('id_chat')->index('id_chat');
            $table->integer('id_emisor')->index('id_emisor');
            $table->text('mensaje')->nullable();
            $table->enum('tipo_mensaje', ['texto', 'imagen', 'archivo'])->nullable()->default('texto');
            $table->string('archivo_url')->nullable();
            $table->dateTime('fecha_envio')->nullable()->useCurrent();
            $table->boolean('leido')->nullable()->default(false);
            $table->boolean('editado')->nullable()->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensaje');
    }
};
