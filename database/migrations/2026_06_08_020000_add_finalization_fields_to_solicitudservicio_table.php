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
            $table->text('detalles_finales')->nullable()->after('descripcion_extra');
            $table->text('fotos_finales')->nullable()->after('detalles_finales');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitudservicio', function (Blueprint $table) {
            $table->dropColumn('fotos_finales');
            $table->dropColumn('detalles_finales');
        });
    }
};
