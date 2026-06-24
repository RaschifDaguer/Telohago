<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE usuario MODIFY carnet_numero VARCHAR(50) NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE usuario MODIFY carnet_foto VARCHAR(255) NOT NULL DEFAULT ''");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE usuario MODIFY carnet_numero VARCHAR(50) NOT NULL");
        DB::statement("ALTER TABLE usuario MODIFY carnet_foto VARCHAR(255) NOT NULL");
    }
};
