<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Documento;

class DocumentoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('documento.visualizar');
    }

    public function view(User $user, Documento $documento): bool
    {
        return $user->can('documento.visualizar') && $user->podeAcessarDocumento($documento);
    }

    public function create(User $user): bool
    {
        return $user->can('documento.upload');
    }

    public function update(User $user, Documento $documento): bool
    {
        return ($user->can('documento.versionar') && $user->podeAcessarDocumento($documento))
            || ($user->id === $documento->user_criacao_id);
    }

    public function assinar(User $user, Documento $documento): bool
    {
        if (!$user->can('assinatura.assinar')) {
            return false;
        }

        // Verifica se tem assinatura pendente
        return $documento->assinaturasPendentes()
            ->where('user_id', $user->id)
            ->where('status', 'pendente')
            ->exists();
    }
}
