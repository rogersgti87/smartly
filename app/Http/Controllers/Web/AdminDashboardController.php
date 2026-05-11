<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\User;
use App\Models\Assinatura;
use App\Models\RespostaRapida;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard principal
     */
    public function index()
    {
        $stats = [
            'total_empresas' => Empresa::count(),
            'empresas_ativas' => Empresa::where('ativo', true)->count(),
            'total_usuarios' => User::where('is_admin', false)->count(),
            'total_assinaturas' => Assinatura::where('status', 'ativa')->count(),
            'total_respostas' => RespostaRapida::count(),
        ];

        $empresasRecentes = Empresa::with('assinaturaAtiva.plano')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $usuariosRecentes = User::where('is_admin', false)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'empresasRecentes', 'usuariosRecentes'));
    }
}
