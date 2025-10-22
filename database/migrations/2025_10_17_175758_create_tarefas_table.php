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
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_servico_id')->constrained('categorias_servico')->onDelete('cascade');
            $table->string('nome'); // Nome da tarefa específica
            $table->text('descricao')->nullable(); // Descrição detalhada
            $table->json('itens_proibidos')->nullable(); // Para ESTOQUE -> CONSUMO (carcaça bovina, refrigerante)
            $table->boolean('obrigatoria')->default(true);
            $table->integer('ordem')->default(0); // Para ordenação na tela
            $table->boolean('ativa')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarefas');
    }
};
