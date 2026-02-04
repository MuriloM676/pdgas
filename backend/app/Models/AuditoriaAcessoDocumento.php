<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaAcessoDocumento extends Model
{
    use HasFactory;

    protected $table = 'auditoria_acessos_documento';

    protected $fillable = [
        'documento_id',
        'documento_arquivo_id',
        'user_id',
        'acao',
        'ip_address',
        'user_agent',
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

    public static function registrar(
        int $documentoId,
        string $acao,
        ?int $documentoArquivoId = null
    ): void {
        static::create([
            'documento_id' => $documentoId,
            'documento_arquivo_id' => $documentoArquivoId,
            'user_id' => auth()->id(),
            'acao' => $acao,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
