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
        Schema::table('usuario', function (Blueprint $table) {
            if (!Schema::hasColumn('usuario', 'carnet_numero')) {
                $table->string('carnet_numero', 50)->nullable();
            }
            if (!Schema::hasColumn('usuario', 'carnet_foto')) {
                $table->string('carnet_foto')->nullable();
            }
            if (!Schema::hasColumn('usuario', 'documentos_trabajador')) {
                $table->text('documentos_trabajador')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            if (Schema::hasColumn('usuario', 'carnet_numero')) {
                $table->dropColumn('carnet_numero');
            }
            if (Schema::hasColumn('usuario', 'carnet_foto')) {
                $table->dropColumn('carnet_foto');
            }
            if (Schema::hasColumn('usuario', 'documentos_trabajador')) {
                $table->dropColumn('documentos_trabajador');
            }
        });
    }
};
