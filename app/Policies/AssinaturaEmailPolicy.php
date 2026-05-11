<?php

namespace App\Policies;

use App\Models\AssinaturaEmail;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssinaturaEmailPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AssinaturaEmail $assinaturaEmail): Response
    {
        $empresaId = request()->input('empresa_id');

        if ($assinaturaEmail->empresa_id !== $empresaId) {
            return Response::deny('Esta assinatura não pertence à sua empresa.');
        }

        if ($assinaturaEmail->user_id === $user->id) {
            return Response::allow();
        }

        return Response::deny('Você não tem permissão para visualizar esta assinatura de e-mail.');
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AssinaturaEmail $assinaturaEmail): Response
    {
        $empresaId = request()->input('empresa_id');

        if ($assinaturaEmail->empresa_id !== $empresaId) {
            return Response::deny('Esta assinatura não pertence à sua empresa.');
        }

        if ($assinaturaEmail->user_id === $user->id) {
            return Response::allow();
        }

        return Response::deny('Você não tem permissão para editar esta assinatura de e-mail.');
    }

    public function delete(User $user, AssinaturaEmail $assinaturaEmail): Response
    {
        return $this->update($user, $assinaturaEmail);
    }
}
