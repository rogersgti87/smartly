<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\Plano;
use App\Models\Assinatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminEmpresaController extends Controller
{
    /**
     * Listar empresas
     */
    public function index(Request $request)
    {
        $query = Empresa::with(['assinaturaAtiva.plano', 'usuarios']);

        // Filtros
        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                  ->orWhere('cnpj', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('ativo', $request->status === 'ativo');
        }

        $empresas = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.empresas.index', compact('empresas'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        $planos = Plano::all();
        return view('admin.empresas.create', compact('planos'));
    }

    /**
     * Salvar nova empresa
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'cnpj' => 'nullable|string|max:18|unique:empresas,cnpj',
            'plano_id' => 'required|exists:planos,id',
        ]);

        DB::beginTransaction();
        try {
            // Criar empresa
            $empresa = Empresa::create([
                'nome' => $request->nome,
                'cnpj' => $request->cnpj,
                'ativo' => true,
            ]);

            // Criar assinatura ativa
            Assinatura::create([
                'empresa_id' => $empresa->id,
                'plano_id' => $request->plano_id,
                'ativo' => true,
                'data_inicio' => now(),
                'proximo_vencimento' => now()->addMonth(),
            ]);

            DB::commit();

            return redirect()
                ->route('admin.empresas.index')
                ->with('success', 'Empresa criada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erro ao criar empresa: ' . $e->getMessage());
        }
    }

    /**
     * Formulário de edição
     */
    public function edit(Empresa $empresa)
    {
        $empresa->load('assinaturaAtiva.plano', 'usuarios');
        $planos = Plano::all();
        
        return view('admin.empresas.edit', compact('empresa', 'planos'));
    }

    /**
     * Atualizar empresa
     */
    public function update(Request $request, Empresa $empresa)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'cnpj' => 'nullable|string|max:18|unique:empresas,cnpj,' . $empresa->id,
            'ativo' => 'boolean',
        ]);

        $empresa->update([
            'nome' => $request->nome,
            'cnpj' => $request->cnpj,
            'ativo' => $request->filled('ativo'),
        ]);

        return redirect()
            ->route('admin.empresas.edit', $empresa)
            ->with('success', 'Empresa atualizada com sucesso!');
    }

    /**
     * Excluir empresa
     */
    public function destroy(Empresa $empresa)
    {
        try {
            $empresa->delete();

            return redirect()
                ->route('admin.empresas.index')
                ->with('success', 'Empresa excluída com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir empresa: ' . $e->getMessage());
        }
    }

    /**
     * Alternar status da empresa
     */
    public function toggleStatus(Empresa $empresa)
    {
        $empresa->update(['ativo' => !$empresa->ativo]);

        $status = $empresa->ativo ? 'ativada' : 'desativada';

        return back()->with('success', "Empresa {$status} com sucesso!");
    }
}
