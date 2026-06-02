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
        Schema::create('habilidades_definicion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sistema_de_juego_id')->constrained('sistemas_de_juegos')->onDelete('cascade');
            $table->foreignId('atributo_definicion_id')->constrained('atributo_definicion')->onDelete('cascade');
            $table->string('nombre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilidades_definicion');
    }
};
