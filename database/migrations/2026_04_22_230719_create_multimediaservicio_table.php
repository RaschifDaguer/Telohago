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
        Schema::create('multimediaservicio', function (Blueprint $table) {
            $table->integer('id_multimedia', true);
            $table->integer('id_servicio')->index('id_servicio');
            $table->enum('tipo', ['imagen', 'video'])->nullable();
            $table->string('url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('multimediaservicio');
    }
};
