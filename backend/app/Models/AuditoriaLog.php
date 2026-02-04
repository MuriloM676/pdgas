<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaLog extends Model
{
    use HasFactory;

    protected $table = 'auditoria_logs';

    protected $fillable = [
        'user_id',
        'orgao_id',
        'acao',
        'modulo',
        'entidade',
        'entidade_id',
        'descricao',
        'dados_antigos',
        'dados_novos',
        'ip_address',
        'user_agent',
        'contexto',
    ];

    protected $casts = [
        'dados_antigos' => 'array',
        'dados_novos' => 'array',
        'contexto' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public static function registrar(
        string $acao,
        string $modulo,
        string $descricao,
        ?int $userId = null,
        ?int $orgaoId = null,
        ?string $entidade = null,
        ?int $entidadeId = null,
        ?array $dadosAntigos = null,
        ?array $dadosNovos = null,
        ?array $contexto = null
    ): void {
        static::create([
            'user_id' => $userId ?? auth()->id(),
            'orgao_id' => $orgaoId ?? auth()->user()?->orgao_id,
            'acao' => $acao,
            'modulo' => $modulo,
            'entidade' => $entidade,
            'entidade_id' => $entidadeId,
            'descricao' => $descricao,
            'dados_antigos' => $dadosAntigos,
            'dados_novos' => $dadosNovos,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'contexto' => $contexto,
        ]);
    }
}
