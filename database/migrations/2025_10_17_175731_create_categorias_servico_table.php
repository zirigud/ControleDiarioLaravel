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
        Schema::create('categorias_servico', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // VR MASTER, VR FRENTE, ESTOQUE -> CONSUMO
            $table->text('descricao')->nullable();
            $table->string('cor')->nullable(); // Para identificação visual
            $table->boolean('ativo')->default(true);
            $table->integer('frequencia_dias')->default(1); // A cada quantos dias verificar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias_servico');
    }
};
