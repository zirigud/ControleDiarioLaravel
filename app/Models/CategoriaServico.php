<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaServico extends Model
{
    protected $table = 'categorias_servico';

    protected $fillable = [
        'nome',
        'descricao',
        'cor',
        'ativo',
        'frequencia_dias'
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'frequencia_dias' => 'integer'
    ];

    /**
     * Relacionamento com tarefas
     */
    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class)->orderBy('ordem');
    }

    /**
     * Tarefas ativas
     */
    public function tarefasAtivas(): HasMany
    {
        return $this->tarefas()->where('ativa', true);
    }
}
