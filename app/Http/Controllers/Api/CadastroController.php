<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\User;
use App\Models\UsuarioEmpresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CadastroController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'empresa_nome' => 'required|string|max:255',
            'empresa_documento' => 'nullable|string|max:20',
            'empresa_telefone' => 'nullable|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->nome,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'ativo' => true,
            ]);

            $empresa = Empresa::create([
                'nome' => $request->empresa_nome,
                'documento' => $request->empresa_documento,
                'email' => $request->email,
                'telefone' => $request->empresa_telefone,
                'ativo' => true,
            ]);

            UsuarioEmpresa::create([
                'empresa_id' => $empresa->id,
                'user_id' => $user->id,
                'perfil' => 'dono',
                'ativo' => true,
            ]);

            DB::commit();

            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Cadastro realizado com sucesso!',
                'token' => $token,
                'usuario' => [
                    'id' => $user->id,
                    'nome' => $user->name,
                    'email' => $user->email,
                ],
                'empresa' => [
                    'id' => $empresa->id,
                    'nome' => $empresa->nome,
                    'perfil' => 'dono',
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Erro ao realizar cadastro.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
