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
        Schema::create('atributo_personaje_valor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atributo_definicion_id')->constrained('atributo_definicion')->onDelete('cascade');
            $table->foreignId('personaje_id')->constrained('personajes')->onDelete('cascade');
            $table->text('valor');
            $table->timestamps();

            $table->unique(['atributo_definicion_id', 'personaje_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atributo_personaje_valors');
    }
};
