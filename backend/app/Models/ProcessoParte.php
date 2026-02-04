<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessoParte extends Model
{
    use HasFactory;

    protected $table = 'processos_partes';

    protected $fillable = [
        'processo_id',
        'tipo',
        'pessoa_tipo',
        'nome',
        'cpf_cnpj',
        'rg',
        'email',
        'telefone',
        'endereco',
        'observacoes',
    ];

    public function processo(): BelongsTo
    {
        return $this->belongsTo(Processo::class);
    }
}
