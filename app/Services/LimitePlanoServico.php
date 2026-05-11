<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Plano;

class LimitePlanoServico
{
    public function verificarLimiteUsuarios(Empresa $empresa, Plano $plano): bool
    {
        $totalUsuarios = $empresa->usuariosEmpresas()
            ->where('ativo', true)
            ->count();

        return $totalUsuarios < $plano->limite_usuarios;
    }

    public function verificarLimiteRespostas(Empresa $empresa, Plano $plano): bool
    {
        $totalRespostas = $empresa->respostasRapidas()
            ->where('ativa', true)
            ->count();

        return $totalRespostas < $plano->limite_respostas;
    }

    public function verificarLimiteAssinaturasEmail(Empresa $empresa, Plano $plano): bool
    {
        $totalAssinaturas = $empresa->assinaturasEmail()
            ->where('ativa', true)
            ->count();

        return $totalAssinaturas < $plano->limite_assinaturas_email;
    }

    public function obterLimitesEmpresa(Empresa $empresa): array
    {
        $assinatura = $empresa->assinaturaAtiva()->first();

        if (!$assinatura) {
            return [
                'usuarios' => ['usado' => 0, 'limite' => 0, 'disponivel' => 0],
                'respostas' => ['usado' => 0, 'limite' => 0, 'disponivel' => 0],
                'assinaturas_email' => ['usado' => 0, 'limite' => 0, 'disponivel' => 0],
                'permite_compartilhadas' => false,
            ];
        }

        $plano = $assinatura->plano;

        $usuariosUsados = $empresa->usuariosEmpresas()->where('ativo', true)->count();
        $respostasUsadas = $empresa->respostasRapidas()->where('ativa', true)->count();
        $assinaturasUsadas = $empresa->assinaturasEmail()->where('ativa', true)->count();

        return [
            'usuarios' => [
                'usado' => $usuariosUsados,
                'limite' => $plano->limite_usuarios,
                'disponivel' => max(0, $plano->limite_usuarios - $usuariosUsados),
            ],
            'respostas' => [
                'usado' => $respostasUsadas,
                'limite' => $plano->limite_respostas,
                'disponivel' => max(0, $plano->limite_respostas - $respostasUsadas),
            ],
            'assinaturas_email' => [
                'usado' => $assinaturasUsadas,
                'limite' => $plano->limite_assinaturas_email,
                'disponivel' => max(0, $plano->limite_assinaturas_email - $assinaturasUsadas),
            ],
            'permite_compartilhadas' => $plano->permite_respostas_compartilhadas,
        ];
    }
}
