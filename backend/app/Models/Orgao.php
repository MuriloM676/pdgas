<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orgao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orgaos';

    protected $fillable = [
        'nome',
        'sigla',
        'cnpj',
        'esfera',
        'endereco',
        'telefone',
        'email',
        'ativo',
        'configuracoes',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'configuracoes' => 'array',
    ];

    public function unidades(): HasMany
    {
        return $this->hasMany(Unidade::class);
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function protocolos(): HasMany
    {
        return $this->hasMany(Protocolo::class);
    }

    public function processos(): HasMany
    {
        return $this->hasMany(Processo::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }
}
