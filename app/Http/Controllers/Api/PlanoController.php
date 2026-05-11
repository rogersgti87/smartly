<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plano;

class PlanoController extends Controller
{
    public function index()
    {
        $planos = Plano::where('ativo', true)
            ->orderBy('valor')
            ->get();

        return response()->json([
            'planos' => $planos->map(function ($plano) {
                return [
                    'id' => $plano->id,
                    'nome' => $plano->nome,
                    'slug' => $plano->slug,
                    'valor' => $plano->valor,
                    'limite_usuarios' => $plano->limite_usuarios,
                    'limite_respostas' => $plano->limite_respostas,
                    'limite_assinaturas_email' => $plano->limite_assinaturas_email,
                    'permite_respostas_compartilhadas' => $plano->permite_respostas_compartilhadas,
                ];
            }),
        ]);
    }
}
