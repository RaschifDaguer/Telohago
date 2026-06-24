<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // These statements assume MySQL. They make the carnet fields NOT NULL.
        // Ensure existing NULL values are replaced with empty string to avoid ALTER errors
        DB::statement("UPDATE usuario SET carnet_numero = '' WHERE carnet_numero IS NULL");
        DB::statement("UPDATE usuario SET carnet_foto = '' WHERE carnet_foto IS NULL");

        DB::statement("ALTER TABLE usuario MODIFY carnet_numero VARCHAR(50) NOT NULL");
        DB::statement("ALTER TABLE usuario MODIFY carnet_foto VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE usuario MODIFY carnet_numero VARCHAR(50) NULL");
        DB::statement("ALTER TABLE usuario MODIFY carnet_foto VARCHAR(255) NULL");
    }
};
