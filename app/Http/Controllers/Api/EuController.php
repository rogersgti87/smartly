<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LimitePlanoServico;
use Illuminate\Http\Request;

class EuController extends Controller
{
    public function __construct(
        private LimitePlanoServico $limitePlanoServico
    ) {}

    public function show(Request $request)
    {
        $user = $request->user();
        $empresaId = $request->input('empresa_id');

        // Se não foi especificado empresa_id, pega a primeira empresa ativa do usuário
        if (!$empresaId) {
            $usuarioEmpresa = $user->usuariosEmpresas()
                ->where('ativo', true)
                ->with(['empresa.assinaturaAtiva.plano'])
                ->first();
        } else {
            $usuarioEmpresa = $user->usuariosEmpresas()
                ->where('empresa_id', $empresaId)
                ->where('ativo', true)
                ->with(['empresa.assinaturaAtiva.plano'])
                ->first();
        }

        if (!$usuarioEmpresa) {
            return response()->json([
                'message' => 'Usuário não vinculado a nenhuma empresa ativa.'
            ], 404);
        }

        $limites = $this->limitePlanoServico->obterLimitesEmpresa($usuarioEmpresa->empresa);

        return response()->json([
            'usuario' => [
                'id' => $user->id,
                'nome' => $user->name,
                'email' => $user->email,
            ],
            'empresa' => [
                'id' => $usuarioEmpresa->empresa->id,
                'nome' => $usuarioEmpresa->empresa->nome,
                'perfil' => $usuarioEmpresa->perfil,
            ],
            'assinatura' => $usuarioEmpresa->empresa->assinaturaAtiva ? [
                'status' => $usuarioEmpresa->empresa->assinaturaAtiva->status,
                'plano' => $usuarioEmpresa->empresa->assinaturaAtiva->plano->nome,
                'data_inicio' => $usuarioEmpresa->empresa->assinaturaAtiva->data_inicio?->format('Y-m-d'),
                'data_fim' => $usuarioEmpresa->empresa->assinaturaAtiva->data_fim?->format('Y-m-d'),
                'proximo_vencimento' => $usuarioEmpresa->empresa->assinaturaAtiva->proximo_vencimento?->format('Y-m-d'),
            ] : null,
            'limites' => $limites,
        ]);
    }
}
