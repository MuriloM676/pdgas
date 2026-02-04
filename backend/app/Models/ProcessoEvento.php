<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessoEvento extends Model
{
    use HasFactory;

    protected $table = 'processos_eventos';

    protected $fillable = [
        'processo_id',
        'user_id',
        'tipo',
        'titulo',
        'descricao',
        'icone',
        'cor',
        'dados',
    ];

    protected $casts = [
        'dados' => 'array',
    ];

    public function processo(): BelongsTo
    {
        return $this->belongsTo(Processo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
