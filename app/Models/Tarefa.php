<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarefa extends Model
{
    protected $fillable = [
        'categoria_servico_id',
        'nome',
        'descricao',
        'itens_proibidos',
        'obrigatoria',
        'ordem',
        'ativa'
    ];

    protected $casts = [
        'itens_proibidos' => 'array',
        'obrigatoria' => 'boolean',
        'ativa' => 'boolean',
        'ordem' => 'integer'
    ];

    /**
     * Relacionamento com categoria de serviço
     */
    public function categoriaServico(): BelongsTo
    {
        return $this->belongsTo(CategoriaServico::class);
    }

    /**
     * Relacionamento com registros diários
     */
    public function registrosDiarios(): HasMany
    {
        return $this->hasMany(RegistroDiario::class);
    }

    /**
     * Verificar se a tarefa foi concluída na data especificada pelo usuário
     */
    public function foiConcluidaEm($data, $userId)
    {
        return $this->registrosDiarios()
            ->where('data_execucao', $data)
            ->where('user_id', $userId)
            ->where('concluida', true)
            ->exists();
    }

    /**
     * Obter registro da tarefa para uma data e usuário específicos
     */
    public function getRegistroEm($data, $userId)
    {
        return $this->registrosDiarios()
            ->where('data_execucao', $data)
            ->where('user_id', $userId)
            ->first();
    }
}
