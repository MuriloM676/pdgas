<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Protocolo;

class ProtocoloPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('protocolo.visualizar');
    }

    public function view(User $user, Protocolo $protocolo): bool
    {
        return $user->can('protocolo.visualizar') && $protocolo->orgao_id === $user->orgao_id;
    }

    public function create(User $user): bool
    {
        return $user->can('protocolo.criar');
    }

    public function update(User $user, Protocolo $protocolo): bool
    {
        return $user->can('protocolo.editar') && $protocolo->orgao_id === $user->orgao_id;
    }

    public function delete(User $user, Protocolo $protocolo): bool
    {
        return $user->hasRole('ADMIN_GERAL') && $protocolo->orgao_id === $user->orgao_id;
    }
}
