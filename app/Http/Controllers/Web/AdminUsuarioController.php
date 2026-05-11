<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Empresa;
use App\Models\UsuarioEmpresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUsuarioController extends Controller
{
    /**
     * Listar usuários
     */
    public function index(Request $request)
    {
        $query = User::with(['usuariosEmpresas.empresa'])
            ->where('is_admin', false);

        // Filtros
        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function($q) use ($busca) {
                $q->where('name', 'like', "%{$busca}%")
                  ->orWhere('email', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('empresa_id')) {
            $query->whereHas('usuariosEmpresas', function($q) use ($request) {
                $q->where('empresa_id', $request->empresa_id);
            });
        }

        $usuarios = $query->orderBy('created_at', 'desc')->paginate(15);
        $empresas = Empresa::orderBy('nome')->get();

        return view('admin.usuarios.index', compact('usuarios', 'empresas'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        $empresas = Empresa::where('ativo', true)->orderBy('nome')->get();
        return view('admin.usuarios.create', compact('empresas'));
    }

    /**
     * Salvar novo usuário
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'empresa_id' => 'required|exists:empresas,id',
            'perfil' => 'required|in:admin,usuario',
        ]);

        DB::beginTransaction();
        try {
            // Criar usuário
            $usuario = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_admin' => false,
            ]);

            // Vincular à empresa
            UsuarioEmpresa::create([
                'user_id' => $usuario->id,
                'empresa_id' => $request->empresa_id,
                'perfil' => $request->perfil,
                'ativo' => true,
            ]);

            DB::commit();

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuário criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erro ao criar usuário: ' . $e->getMessage());
        }
    }

    /**
     * Formulário de edição
     */
    public function edit(User $usuario)
    {
        if ($usuario->is_admin) {
            abort(403, 'Não é possível editar administradores.');
        }

        $usuario->load('usuariosEmpresas.empresa');
        $empresas = Empresa::where('ativo', true)->orderBy('nome')->get();

        return view('admin.usuarios.edit', compact('usuario', 'empresas'));
    }

    /**
     * Atualizar usuário
     */
    public function update(Request $request, User $usuario)
    {
        if ($usuario->is_admin) {
            abort(403, 'Não é possível editar administradores.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:6',
        ]);

        $dados = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $dados['password'] = Hash::make($request->password);
        }

        $usuario->update($dados);

        return redirect()
            ->route('admin.usuarios.edit', $usuario)
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Excluir usuário
     */
    public function destroy(User $usuario)
    {
        if ($usuario->is_admin) {
            abort(403, 'Não é possível excluir administradores.');
        }

        try {
            $usuario->delete();

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuário excluído com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir usuário: ' . $e->getMessage());
        }
    }
}
