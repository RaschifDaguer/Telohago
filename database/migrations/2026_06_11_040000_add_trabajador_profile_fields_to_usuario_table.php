<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            if (!Schema::hasColumn('usuario', 'fecha_nacimiento')) {
                $table->date('fecha_nacimiento')->nullable()->after('ultimo_login');
            }
            if (!Schema::hasColumn('usuario', 'experiencia')) {
                $table->text('experiencia')->nullable()->after('fecha_nacimiento');
            }
            if (!Schema::hasColumn('usuario', 'habilidades')) {
                $table->string('habilidades', 500)->nullable()->after('experiencia');
            }
            if (!Schema::hasColumn('usuario', 'empresa')) {
                $table->string('empresa', 255)->nullable()->after('habilidades');
            }
            if (!Schema::hasColumn('usuario', 'sitio_web')) {
                $table->string('sitio_web', 255)->nullable()->after('empresa');
            }
            if (!Schema::hasColumn('usuario', 'carnet_numero')) {
                $table->string('carnet_numero', 50)->nullable()->after('sitio_web');
            }
            if (!Schema::hasColumn('usuario', 'carnet_foto')) {
                $table->string('carnet_foto')->nullable()->after('carnet_numero');
            }
            if (!Schema::hasColumn('usuario', 'documentos_trabajador')) {
                $table->text('documentos_trabajador')->nullable()->after('carnet_foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuario', function (Blueprint $table) {
            if (Schema::hasColumn('usuario', 'documentos_trabajador')) {
                $table->dropColumn('documentos_trabajador');
            }
            if (Schema::hasColumn('usuario', 'carnet_foto')) {
                $table->dropColumn('carnet_foto');
            }
            if (Schema::hasColumn('usuario', 'carnet_numero')) {
                $table->dropColumn('carnet_numero');
            }
            if (Schema::hasColumn('usuario', 'sitio_web')) {
                $table->dropColumn('sitio_web');
            }
            if (Schema::hasColumn('usuario', 'empresa')) {
                $table->dropColumn('empresa');
            }
            if (Schema::hasColumn('usuario', 'habilidades')) {
                $table->dropColumn('habilidades');
            }
            if (Schema::hasColumn('usuario', 'experiencia')) {
                $table->dropColumn('experiencia');
            }
            if (Schema::hasColumn('usuario', 'fecha_nacimiento')) {
                $table->dropColumn('fecha_nacimiento');
            }
        });
    }
};
