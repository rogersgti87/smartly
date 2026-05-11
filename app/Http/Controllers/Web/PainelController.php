<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\RespostaRapida;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PainelController extends Controller
{
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route('painel.dashboard');
        }
        
        return view('painel.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('painel.dashboard'));
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('painel.login');
    }

    public function dashboard()
    {
        $user = auth()->user();
        
        // Buscar empresa do usuário (empresa ativa E vinculação ativa)
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return view('painel.sem-empresa');
        }

        // Estatísticas
        $stats = [
            'total_respostas' => RespostaRapida::where('user_id', $user->id)
                ->where('empresa_id', $empresa->id)
                ->count(),
            'respostas_ativas' => RespostaRapida::where('user_id', $user->id)
                ->where('empresa_id', $empresa->id)
                ->where('ativa', true)
                ->count(),
            'respostas_compartilhadas' => RespostaRapida::where('empresa_id', $empresa->id)
                ->where('compartilhada', true)
                ->count(),
        ];

        return view('painel.dashboard', compact('user', 'empresa', 'stats'));
    }

    public function respostas()
    {
        $user = auth()->user();
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return redirect()->route('painel.dashboard')->with('error', 'Você não está vinculado a nenhuma empresa ativa.');
        }

        $respostas = RespostaRapida::where('user_id', $user->id)
            ->where('empresa_id', $empresa->id)
            ->orderBy('titulo')
            ->get();

        return view('painel.respostas', compact('respostas', 'empresa'));
    }

    public function empresa()
    {
        $user = auth()->user();
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return redirect()->route('painel.dashboard')->with('error', 'Você não está vinculado a nenhuma empresa ativa.');
        }

        $assinatura = $empresa->assinaturaAtiva;
        $perfilUsuario = $user->empresas()->where('empresas.id', $empresa->id)->first()->pivot->perfil ?? 'membro';

        return view('painel.empresa', compact('empresa', 'assinatura', 'perfilUsuario'));
    }

    public function editarEmpresa()
    {
        $user = auth()->user();
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return redirect()->route('painel.dashboard')->with('error', 'Você não está vinculado a nenhuma empresa ativa.');
        }

        $perfilUsuario = $user->empresas()->where('empresas.id', $empresa->id)->first()->pivot->perfil ?? 'membro';

        if (!in_array($perfilUsuario, ['dono', 'administrador'])) {
            return redirect()->route('painel.empresa')->with('error', 'Apenas donos e administradores podem editar a empresa.');
        }

        return view('painel.empresa-editar', compact('empresa'));
    }

    public function atualizarEmpresa(Request $request)
    {
        $user = auth()->user();
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return redirect()->route('painel.dashboard')->with('error', 'Você não está vinculado a nenhuma empresa ativa.');
        }

        $perfilUsuario = $user->empresas()->where('empresas.id', $empresa->id)->first()->pivot->perfil ?? 'membro';

        if (!in_array($perfilUsuario, ['dono', 'administrador'])) {
            return redirect()->route('painel.empresa')->with('error', 'Apenas donos e administradores podem editar a empresa.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'dominio' => 'nullable|string|max:255',
        ]);

        $empresa->update($request->only(['nome', 'dominio']));

        return redirect()->route('painel.empresa')->with('success', 'Empresa atualizada com sucesso!');
    }

    public function perfil()
    {
        $user = auth()->user();
        return view('painel.perfil', compact('user'));
    }

    public function atualizarPerfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('painel.perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function criarResposta()
    {
        return view('painel.resposta-criar');
    }

    public function salvarResposta(Request $request)
    {
        $user = auth()->user();
        $empresa = $user->empresas()
            ->wherePivot('ativo', true)
            ->where('empresas.ativo', true)
            ->first();
        
        if (!$empresa) {
            return redirect()->route('painel.dashboard')->with('error', 'Você não está vinculado a nenhuma empresa ativa.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'atalho' => 'required|string|max:80|regex:/^\/[a-zA-Z0-9_-]+$/',
            'conteudo' => 'required|string',
            'e_html' => 'boolean',
        ]);

        // Verificar se atalho já existe
        $atalhoExiste = RespostaRapida::where('empresa_id', $empresa->id)
            ->where('user_id', $user->id)
            ->where('atalho', $request->atalho)
            ->exists();

        if ($atalhoExiste) {
            return back()->withErrors(['atalho' => 'Este atalho já está em uso.'])->withInput();
        }

        RespostaRapida::create([
            'empresa_id' => $empresa->id,
            'user_id' => $user->id,
            'titulo' => $request->titulo,
            'atalho' => $request->atalho,
            'conteudo' => $request->conteudo,
            'e_html' => $request->input('e_html', true),
            'compartilhada' => false,
            'ativa' => true,
            'ordem' => 0,
        ]);

        return redirect()->route('painel.respostas')->with('success', 'Resposta criada com sucesso!');
    }

    public function editarResposta($id)
    {
        $user = auth()->user();
        $resposta = RespostaRapida::where('user_id', $user->id)->findOrFail($id);
        
        return view('painel.resposta-editar', compact('resposta'));
    }

    public function atualizarResposta(Request $request, $id)
    {
        try {
            if (!auth()->check()) {
                return redirect()->route('painel.login')
                    ->with('error', 'Sua sessão expirou. Por favor, faça login novamente.');
            }

            $user = auth()->user();
            $resposta = RespostaRapida::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'atalho' => 'required|string|max:80|regex:/^\/[a-zA-Z0-9_-]+$/',
            'conteudo' => 'required|string',
            'e_html' => 'boolean',
            'ativa' => 'boolean',
        ]);

        // Verificar se atalho já existe (exceto o atual)
        $atalhoExiste = RespostaRapida::where('empresa_id', $resposta->empresa_id)
            ->where('user_id', $user->id)
            ->where('atalho', $request->atalho)
            ->where('id', '!=', $id)
            ->exists();

        if ($atalhoExiste) {
            return back()->withErrors(['atalho' => 'Este atalho já está em uso.'])->withInput();
        }

        $dadosAtualizacao = [
            'titulo' => $request->titulo,
            'atalho' => $request->atalho,
            'conteudo' => $request->conteudo,
            'e_html' => $request->input('e_html', true),
            'ativa' => $request->boolean('ativa', true),
        ];

            $resposta->update($dadosAtualizacao);

            return redirect()->route('painel.respostas')->with('success', 'Resposta atualizada com sucesso!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erro ao atualizar resposta: ' . $e->getMessage()])->withInput();
        }
    }

    public function excluirResposta($id)
    {
        $user = auth()->user();
        $resposta = RespostaRapida::where('user_id', $user->id)->findOrFail($id);
        $resposta->delete();

        return redirect()->route('painel.respostas')->with('success', 'Resposta excluída com sucesso!');
    }
}
