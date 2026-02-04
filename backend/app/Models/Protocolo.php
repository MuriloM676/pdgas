<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Protocolo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'protocolos';

    protected $fillable = [
        'numero',
        'ano',
        'sequencial',
        'digito_verificador',
        'orgao_id',
        'unidade_origem_id',
        'unidade_destino_id',
        'user_criacao_id',
        'tipo',
        'assunto',
        'interessado',
        'cpf_cnpj_interessado',
        'prioridade',
        'sigilo',
        'status',
        'processo_id',
        'observacoes',
        'metadados',
        'data_protocolo',
    ];

    protected $casts = [
        'metadados' => 'array',
        'data_protocolo' => 'datetime',
    ];

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_origem_id');
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_destino_id');
    }

    public function userCriacao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_criacao_id');
    }

    public function processo(): HasOne
    {
        return $this->hasOne(Processo::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    public static function gerarNumero(int $orgaoId, int $ano = null): array
    {
        $ano = $ano ?? now()->year;
        
        $ultimoProtocolo = static::where('orgao_id', $orgaoId)
            ->where('ano', $ano)
            ->orderBy('sequencial', 'desc')
            ->first();
        
        $sequencial = $ultimoProtocolo ? $ultimoProtocolo->sequencial + 1 : 1;
        
        // Calcula dígito verificador (módulo 11)
        $numero = str_pad($sequencial, 6, '0', STR_PAD_LEFT) . $ano;
        $dv = static::calcularDigitoVerificador($numero);
        
        $numeroCompleto = sprintf('%06d/%04d-%02d', $sequencial, $ano, $dv);
        
        return [
            'numero' => $numeroCompleto,
            'ano' => $ano,
            'sequencial' => $sequencial,
            'digito_verificador' => $dv,
        ];
    }

    protected static function calcularDigitoVerificador(string $numero): int
    {
        $soma = 0;
        $multiplicador = 2;
        
        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $soma += (int)$numero[$i] * $multiplicador;
            $multiplicador = $multiplicador == 9 ? 2 : $multiplicador + 1;
        }
        
        $resto = $soma % 11;
        return $resto < 2 ? 0 : 11 - $resto;
    }
}
