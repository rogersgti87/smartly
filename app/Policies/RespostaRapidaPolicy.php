<?php

namespace App\Policies;

use App\Models\RespostaRapida;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RespostaRapidaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, RespostaRapida $respostaRapida): Response
    {
        $empresaId = request()->input('empresa_id');

        if ($respostaRapida->empresa_id !== $empresaId) {
            return Response::deny('Esta resposta rápida não pertence à sua empresa.');
        }

        if ($respostaRapida->compartilhada) {
            return Response::allow();
        }

        if ($respostaRapida->user_id === $user->id) {
            return Response::allow();
        }

        return Response::deny('Você não tem permissão para visualizar esta resposta rápida.');
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, RespostaRapida $respostaRapida): Response
    {
        $empresaId = request()->input('empresa_id');
        $perfilUsuario = request()->attributes->get('perfil_usuario');

        if ($respostaRapida->empresa_id !== $empresaId) {
            return Response::deny('Esta resposta rápida não pertence à sua empresa.');
        }

        if ($respostaRapida->compartilhada) {
            if (in_array($perfilUsuario, ['dono', 'administrador'])) {
                return Response::allow();
            }

            return Response::deny('Apenas administradores podem editar respostas compartilhadas.');
        }

        if ($respostaRapida->user_id === $user->id) {
            return Response::allow();
        }

        return Response::deny('Você não tem permissão para editar esta resposta rápida.');
    }

    public function delete(User $user, RespostaRapida $respostaRapida): Response
    {
        return $this->update($user, $respostaRapida);
    }
}
