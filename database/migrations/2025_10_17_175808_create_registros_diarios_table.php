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
        Schema::create('registros_diarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarefa_id')->constrained('tarefas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('data_execucao');
            $table->boolean('concluida')->default(false);
            $table->time('horario_inicio')->nullable();
            $table->time('horario_fim')->nullable();
            $table->text('observacoes')->nullable();
            $table->json('dados_extras')->nullable(); // Para armazenar dados específicos como quantidades, etc.
            $table->timestamps();

            // Evitar duplicação: uma tarefa por usuário por data
            $table->unique(['tarefa_id', 'user_id', 'data_execucao']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_diarios');
    }
};
