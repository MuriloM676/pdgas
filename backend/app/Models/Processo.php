<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Processo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'processos';

    protected $fillable = [
        'numero',
        'orgao_id',
        'unidade_atual_id',
        'unidade_criacao_id',
        'user_criacao_id',
        'user_responsavel_id',
        'protocolo_id',
        'tipo',
        'assunto',
        'prioridade',
        'sigilo',
        'status',
        'data_abertura',
        'data_prazo',
        'data_conclusao',
        'dias_prazo',
        'prazo_vencido',
        'observacoes',
        'metadados',
    ];

    protected $casts = [
        'metadados' => 'array',
        'data_abertura' => 'date',
        'data_prazo' => 'date',
        'data_conclusao' => 'date',
        'prazo_vencido' => 'boolean',
    ];

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function unidadeAtual(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_atual_id');
    }

    public function unidadeCriacao(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_criacao_id');
    }

    public function userCriacao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_criacao_id');
    }

    public function userResponsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_responsavel_id');
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(Protocolo::class);
    }

    public function partes(): HasMany
    {
        return $this->hasMany(ProcessoParte::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(ProcessoMovimentacao::class);
    }

    public function despachos(): HasMany
    {
        return $this->hasMany(ProcessoDespacho::class);
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(ProcessoEvento::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    public static function gerarNumero(int $orgaoId, string $tipo): string
    {
        $ano = now()->year;
        
        $ultimoProcesso = static::where('orgao_id', $orgaoId)
            ->whereYear('data_abertura', $ano)
            ->orderBy('id', 'desc')
            ->first();
        
        $sequencial = $ultimoProcesso ? ((int)explode('.', $ultimoProcesso->numero)[0] + 1) : 1;
        
        // Formato: SEQUENCIAL.ANO/ORGAO-TIPO
        return sprintf('%06d.%04d/%d-%s', $sequencial, $ano, $orgaoId, strtoupper(substr($tipo, 0, 3)));
    }

    public function verificarPrazo(): bool
    {
        if ($this->data_prazo && now()->greaterThan($this->data_prazo)) {
            $this->prazo_vencido = true;
            $this->save();
            return true;
        }
        
        return false;
    }
}
