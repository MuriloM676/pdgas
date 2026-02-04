<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoVersao extends Model
{
    use HasFactory;

    protected $table = 'documentos_versoes';

    protected $fillable = [
        'documento_id',
        'documento_arquivo_id',
        'user_id',
        'versao',
        'motivo',
        'acao',
        'diferencas',
    ];

    protected $casts = [
        'diferencas' => 'array',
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
