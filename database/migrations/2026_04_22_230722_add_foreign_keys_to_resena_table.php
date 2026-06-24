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
        Schema::table('resena', function (Blueprint $table) {
            $table->foreign(['id_solicitud'], 'resena_ibfk_1')->references(['id_solicitud'])->on('solicitudservicio')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_cliente'], 'resena_ibfk_2')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_trabajador'], 'resena_ibfk_3')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resena', function (Blueprint $table) {
            $table->dropForeign('resena_ibfk_1');
            $table->dropForeign('resena_ibfk_2');
            $table->dropForeign('resena_ibfk_3');
        });
    }
};
