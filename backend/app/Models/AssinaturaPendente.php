<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssinaturaPendente extends Model
{
    use HasFactory;

    protected $table = 'assinaturas_pendentes';

    protected $fillable = [
        'documento_id',
        'user_id',
        'status',
        'ordem',
        'obrigatoria',
        'data_limite',
        'data_solicitacao',
        'data_conclusao',
        'observacoes',
        'assinatura_id',
    ];

    protected $casts = [
        'obrigatoria' => 'boolean',
        'data_limite' => 'date',
        'data_solicitacao' => 'datetime',
        'data_conclusao' => 'datetime',
    ];

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assinatura(): BelongsTo
    {
        return $this->belongsTo(Assinatura::class);
    }
}
