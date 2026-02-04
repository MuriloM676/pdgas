<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessoDespacho extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'processos_despachos';

    protected $fillable = [
        'processo_id',
        'user_id',
        'unidade_id',
        'tipo',
        'conteudo',
        'publico',
        'documento_id',
        'metadados',
    ];

    protected $casts = [
        'publico' => 'boolean',
        'metadados' => 'array',
    ];

    public function processo(): BelongsTo
    {
        return $this->belongsTo(Processo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unidade(): BelongsTo
    {
        return $this->belongsTo(Unidade::class);
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }
}
