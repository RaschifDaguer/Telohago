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
        Schema::table('mensaje', function (Blueprint $table) {
            $table->foreign(['id_chat'], 'mensaje_ibfk_1')->references(['id_chat'])->on('chat')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_emisor'], 'mensaje_ibfk_2')->references(['id_usuario'])->on('usuario')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mensaje', function (Blueprint $table) {
            $table->dropForeign('mensaje_ibfk_1');
            $table->dropForeign('mensaje_ibfk_2');
        });
    }
};
