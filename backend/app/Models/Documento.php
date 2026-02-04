<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Documento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documentos';

    protected $fillable = [
        'processo_id',
        'protocolo_id',
        'documento_tipo_id',
        'orgao_id',
        'unidade_id',
        'user_criacao_id',
        'numero',
        'titulo',
        'descricao',
        'sigilo',
        'status',
        'versao_atual',
        'assinado',
        'data_assinatura',
        'tags',
        'metadados',
    ];

    protected $casts = [
        'tags' => 'array',
        'metadados' => 'array',
        'assinado' => 'boolean',
        'data_assinatura' => 'datetime',
    ];

    public function processo(): BelongsTo
    {
        return $this->belongsTo(Processo::class);
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(Protocolo::class);
    }

    public function documentoTipo(): BelongsTo
    {
        return $this->belongsTo(DocumentoTipo::class);
    }

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function unidade(): BelongsTo
    {
        return $this->belongsTo(Unidade::class);
    }

    public function userCriacao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_criacao_id');
    }

    public function arquivos(): HasMany
    {
        return $this->hasMany(DocumentoArquivo::class);
    }

    public function arquivoAtual()
    {
        return $this->hasOne(DocumentoArquivo::class)->where('versao_atual', true);
    }

    public function versoes(): HasMany
    {
        return $this->hasMany(DocumentoVersao::class);
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    public function assinaturasPendentes(): HasMany
    {
        return $this->hasMany(AssinaturaPendente::class);
    }

    public function acessos(): HasMany
    {
        return $this->hasMany(AuditoriaAcessoDocumento::class);
    }
}
