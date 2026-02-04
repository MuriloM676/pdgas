<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class DocumentoArquivo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documentos_arquivos';

    protected $fillable = [
        'documento_id',
        'nome_original',
        'nome_arquivo',
        'extensao',
        'mime_type',
        'tamanho',
        'hash_sha256',
        'storage_driver',
        'storage_path',
        'bucket',
        'versao',
        'versao_atual',
        'user_upload_id',
        'observacoes',
        'metadados',
    ];

    protected $casts = [
        'versao_atual' => 'boolean',
        'metadados' => 'array',
    ];

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }

    public function userUpload(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_upload_id');
    }

    public function versoes(): HasMany
    {
        return $this->hasMany(DocumentoVersao::class);
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    public function getUrlAttribute(): string
    {
        if ($this->storage_driver === 's3') {
            return Storage::disk('s3')->temporaryUrl(
                $this->storage_path,
                now()->addMinutes(5)
            );
        }
        
        return Storage::disk('local')->url($this->storage_path);
    }

    public function calcularHash(): string
    {
        if ($this->storage_driver === 's3') {
            $conteudo = Storage::disk('s3')->get($this->storage_path);
        } else {
            $conteudo = Storage::disk('local')->get($this->storage_path);
        }
        
        return hash('sha256', $conteudo);
    }

    public function verificarIntegridade(): bool
    {
        return $this->calcularHash() === $this->hash_sha256;
    }
}
