<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AutenticacaoController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)
            ->where('ativo', true)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciais inválidas.'
            ], 401);
        }

        $usuarioEmpresa = $user->usuariosEmpresas()
            ->where('ativo', true)
            ->with(['empresa.assinaturaAtiva.plano'])
            ->first();

        if (!$usuarioEmpresa) {
            return response()->json([
                'message' => 'Usuário não vinculado a nenhuma empresa ativa.'
            ], 403);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token' => $token,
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
                'data_fim' => $usuarioEmpresa->empresa->assinaturaAtiva->data_fim?->format('Y-m-d'),
            ] : null,
        ]);
    }

    public function sair(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso.'
        ]);
    }
}
