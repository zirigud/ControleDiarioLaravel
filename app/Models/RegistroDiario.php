<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroDiario extends Model
{
    protected $table = 'registros_diarios';

    protected $fillable = [
        'tarefa_id',
        'user_id',
        'data_execucao',
        'concluida',
        'horario_inicio',
        'horario_fim',
        'observacoes',
        'dados_extras'
    ];

    protected $casts = [
        'data_execucao' => 'date',
        'concluida' => 'boolean',
        'horario_inicio' => 'datetime:H:i',
        'horario_fim' => 'datetime:H:i',
        'dados_extras' => 'array'
    ];

    /**
     * Relacionamento com tarefa
     */
    public function tarefa(): BelongsTo
    {
        return $this->belongsTo(Tarefa::class);
    }

    /**
     * Relacionamento com usuário
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calcular tempo gasto na tarefa
     */
    public function getTempoGastoAttribute()
    {
        if ($this->horario_inicio && $this->horario_fim) {
            return $this->horario_inicio->diffInMinutes($this->horario_fim);
        }

        return null;
    }

    /**
     * Scope para filtrar por data
     */
    public function scopePorData($query, $data)
    {
        return $query->where('data_execucao', $data);
    }

    /**
     * Scope para filtrar por usuário
     */
    public function scopePorUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para tarefas concluídas
     */
    public function scopeConcluidas($query)
    {
        return $query->where('concluida', true);
    }
}
