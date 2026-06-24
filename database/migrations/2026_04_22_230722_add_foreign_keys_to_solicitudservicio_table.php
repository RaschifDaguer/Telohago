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
        Schema::table('solicitudservicio', function (Blueprint $table) {
            $table->foreign(['id_cliente'], 'solicitudservicio_ibfk_1')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_servicio'], 'solicitudservicio_ibfk_2')->references(['id_servicio'])->on('servicio')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitudservicio', function (Blueprint $table) {
            $table->dropForeign('solicitudservicio_ibfk_1');
            $table->dropForeign('solicitudservicio_ibfk_2');
        });
    }
};
