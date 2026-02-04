<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Processo;

class ProcessoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('processo.visualizar');
    }

    public function view(User $user, Processo $processo): bool
    {
        return $user->can('processo.visualizar') && $user->podeAcessarProcesso($processo);
    }

    public function create(User $user): bool
    {
        return $user->can('processo.criar');
    }

    public function update(User $user, Processo $processo): bool
    {
        return $user->can('processo.editar') && $user->podeAcessarProcesso($processo);
    }

    public function tramitar(User $user, Processo $processo): bool
    {
        return $user->can('processo.tramitar') && $user->podeAcessarProcesso($processo);
    }

    public function receber(User $user, Processo $processo): bool
    {
        return $user->can('processo.receber') && $user->podeAcessarProcesso($processo);
    }

    public function concluir(User $user, Processo $processo): bool
    {
        return $user->can('processo.concluir') && $user->podeAcessarProcesso($processo);
    }
}
