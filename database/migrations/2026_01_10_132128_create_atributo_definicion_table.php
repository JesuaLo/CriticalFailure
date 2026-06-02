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
        Schema::create('atributo_definicion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sistema_de_juego_id')->constrained('sistemas_de_juegos')->onDelete('cascade');
            $table->string('nombre');
            $table->string('abreviatura')->nullable();
            $table->string('tipo_dato')->default('integer');
            $table->timestamps();

            $table->unique(['sistema_de_juego_id', 'nombre']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atributo_definicion');
    }
};
