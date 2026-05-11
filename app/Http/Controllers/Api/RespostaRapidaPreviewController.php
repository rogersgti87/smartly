<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\VariavelTemplateServico;
use Illuminate\Http\Request;

class RespostaRapidaPreviewController extends Controller
{
    public function __construct(
        private VariavelTemplateServico $variavelServico
    ) {}

    public function preview(Request $request)
    {
        $request->validate([
            'conteudo' => 'required|string',
            'contexto' => 'array',
        ]);

        $contexto = $request->input('contexto', []);
        
        $conteudoPreview = $this->variavelServico->substituirVariaveis(
            $request->conteudo,
            $contexto
        );

        return response()->json([
            'original' => $request->conteudo,
            'preview' => $conteudoPreview,
            'variaveis_disponiveis' => $this->variavelServico->obterVariaveisDisponiveis(),
        ]);
    }
}
