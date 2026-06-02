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
        Schema::create('habilidades_personaje_valor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habilidad_definicion_id')->constrained('habilidades_definicion')->onDelete('cascade');
            $table->foreignId('personaje_id')->constrained('personajes')->onDelete('cascade');
            $table->integer('entrenamiento')->default(0); // 0 = no entrenado, 1 = entrenado, 2 = experto, 0.5 = Entrenamiento de Bardo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilidades_personaje_valor');
    }
};
