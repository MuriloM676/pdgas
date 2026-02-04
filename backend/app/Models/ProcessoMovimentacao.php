<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessoMovimentacao extends Model
{
    use HasFactory;

    protected $table = 'processos_movimentacoes';

    protected $fillable = [
        'processo_id',
        'unidade_origem_id',
        'unidade_destino_id',
        'user_origem_id',
        'user_destino_id',
        'tipo',
        'despacho',
        'status',
        'data_envio',
        'data_recebimento',
        'data_visualizacao',
        'urgente',
        'metadados',
    ];

    protected $casts = [
        'metadados' => 'array',
        'urgente' => 'boolean',
        'data_envio' => 'datetime',
        'data_recebimento' => 'datetime',
        'data_visualizacao' => 'datetime',
    ];

    public function processo(): BelongsTo
    {
        return $this->belongsTo(Processo::class);
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_origem_id');
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_destino_id');
    }

    public function userOrigem(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_origem_id');
    }

    public function userDestino(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_destino_id');
    }
}
