<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Unidade extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'unidades';

    protected $fillable = [
        'orgao_id',
        'unidade_pai_id',
        'nome',
        'sigla',
        'tipo',
        'endereco',
        'telefone',
        'email',
        'responsavel',
        'ativo',
        'pode_receber_protocolo',
        'ordem',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'pode_receber_protocolo' => 'boolean',
    ];

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function unidadePai(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_pai_id');
    }

    public function unidadesFilhas(): HasMany
    {
        return $this->hasMany(Unidade::class, 'unidade_pai_id');
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'usuarios_unidades', 'unidade_id', 'user_id')
            ->withPivot(['padrao', 'ativo'])
            ->withTimestamps();
    }

    public function protocolosOrigem(): HasMany
    {
        return $this->hasMany(Protocolo::class, 'unidade_origem_id');
    }

    public function protocolosDestino(): HasMany
    {
        return $this->hasMany(Protocolo::class, 'unidade_destino_id');
    }

    public function processos(): HasMany
    {
        return $this->hasMany(Processo::class, 'unidade_atual_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }
}
