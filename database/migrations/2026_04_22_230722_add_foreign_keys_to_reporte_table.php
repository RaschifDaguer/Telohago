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
        Schema::table('reporte', function (Blueprint $table) {
            $table->foreign(['id_usuario_reportado'], 'reporte_ibfk_1')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_usuario_reporta'], 'reporte_ibfk_2')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reporte', function (Blueprint $table) {
            $table->dropForeign('reporte_ibfk_1');
            $table->dropForeign('reporte_ibfk_2');
        });
    }
};
