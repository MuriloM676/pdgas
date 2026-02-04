<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentoTipo extends Model
{
    use HasFactory;

    protected $table = 'documentos_tipos';

    protected $fillable = [
        'nome',
        'codigo',
        'descricao',
        'categoria',
        'requer_assinatura',
        'ativo',
        'ordem',
        'configuracoes',
    ];

    protected $casts = [
        'requer_assinatura' => 'boolean',
        'ativo' => 'boolean',
        'configuracoes' => 'array',
    ];

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }
}
