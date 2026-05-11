<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GarantirEmpresaAtiva
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Não autenticado.'
            ], 401);
        }

        $empresaId = $request->header('X-Empresa-Id') 
            ?? $request->input('empresa_id')
            ?? session('empresa_id');

        if (!$empresaId) {
            $primeiraEmpresa = $user->empresas()->first();
            
            if (!$primeiraEmpresa) {
                return response()->json([
                    'message' => 'Usuário não está vinculado a nenhuma empresa.'
                ], 403);
            }

            $empresaId = $primeiraEmpresa->id;
        }

        $usuarioEmpresa = $user->usuariosEmpresas()
            ->where('empresa_id', $empresaId)
            ->where('ativo', true)
            ->first();

        if (!$usuarioEmpresa) {
            return response()->json([
                'message' => 'Usuário não tem acesso a esta empresa ou empresa está inativa.'
            ], 403);
        }

        if (!$usuarioEmpresa->empresa->ativo) {
            return response()->json([
                'message' => 'Empresa inativa.'
            ], 403);
        }

        $request->merge(['empresa_id' => $empresaId]);
        $request->attributes->set('empresa', $usuarioEmpresa->empresa);
        $request->attributes->set('perfil_usuario', $usuarioEmpresa->perfil);

        return $next($request);
    }
}
