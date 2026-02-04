<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'orgao_id',
        'nome',
        'email',
        'cpf',
        'matricula',
        'cargo',
        'telefone',
        'password',
        'ativo',
        'primeiro_acesso',
        'ultimo_acesso',
        'foto_perfil',
        'preferencias',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ativo' => 'boolean',
        'primeiro_acesso' => 'boolean',
        'ultimo_acesso' => 'datetime',
        'preferencias' => 'array',
    ];

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function unidades(): BelongsToMany
    {
        return $this->belongsToMany(Unidade::class, 'usuarios_unidades', 'user_id', 'unidade_id')
            ->withPivot(['padrao', 'ativo'])
            ->withTimestamps();
    }

    public function unidadePadrao()
    {
        return $this->unidades()->wherePivot('padrao', true)->first();
    }

    public function protocolos(): HasMany
    {
        return $this->hasMany(Protocolo::class, 'user_criacao_id');
    }

    public function processosCriados(): HasMany
    {
        return $this->hasMany(Processo::class, 'user_criacao_id');
    }

    public function processosResponsavel(): HasMany
    {
        return $this->hasMany(Processo::class, 'user_responsavel_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'user_criacao_id');
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    public function assinaturasPendentes(): HasMany
    {
        return $this->hasMany(AssinaturaPendente::class);
    }

    public function auditoriaLogs(): HasMany
    {
        return $this->hasMany(AuditoriaLog::class);
    }

    public function podeAcessarProcesso(Processo $processo): bool
    {
        // Admin geral pode tudo
        if ($this->hasRole('ADMIN_GERAL')) {
            return true;
        }

        // Auditor pode ver tudo do seu órgão
        if ($this->hasRole('AUDITOR') && $processo->orgao_id === $this->orgao_id) {
            return true;
        }

        // Verifica se está na unidade atual do processo
        $unidadeIds = $this->unidades->pluck('id')->toArray();
        if (in_array($processo->unidade_atual_id, $unidadeIds)) {
            return true;
        }

        // Verifica se é responsável
        if ($processo->user_responsavel_id === $this->id) {
            return true;
        }

        // Verifica se criou o processo
        if ($processo->user_criacao_id === $this->id) {
            return true;
        }

        return false;
    }

    public function podeAcessarDocumento(Documento $documento): bool
    {
        // Admin geral pode tudo
        if ($this->hasRole('ADMIN_GERAL')) {
            return true;
        }

        // Verifica sigilo
        if ($documento->sigilo === 'secreto') {
            // Apenas criador e assinantes
            if ($documento->user_criacao_id === $this->id) {
                return true;
            }
            if ($documento->assinaturas()->where('user_id', $this->id)->exists()) {
                return true;
            }
            return false;
        }

        if ($documento->sigilo === 'restrito') {
            // Unidades autorizadas
            $unidadeIds = $this->unidades->pluck('id')->toArray();
            if (in_array($documento->unidade_id, $unidadeIds)) {
                return true;
            }
        }

        // Público: qualquer usuário do órgão
        if ($documento->sigilo === 'publico' && $documento->orgao_id === $this->orgao_id) {
            return true;
        }

        return false;
    }
}
