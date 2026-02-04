<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assinatura extends Model
{
    use HasFactory;

    protected $table = 'assinaturas';

    protected $fillable = [
        'documento_id',
        'documento_arquivo_id',
        'user_id',
        'tipo',
        'status',
        'hash_documento',
        'hash_assinatura',
        'certificado_digital',
        'ip_address',
        'user_agent',
        'geolocation',
        'data_assinatura',
        'justificativa_rejeicao',
        'metadados',
    ];

    protected $casts = [
        'geolocation' => 'array',
        'metadados' => 'array',
        'data_assinatura' => 'datetime',
    ];

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }

    public function documentoArquivo(): BelongsTo
    {
        return $this->belongsTo(DocumentoArquivo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
