<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RespostaRapida;
use App\Services\LimitePlanoServico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RespostaRapidaController extends Controller
{
    public function __construct(
        private LimitePlanoServico $limitePlanoServico
    ) {}

    public function index(Request $request)
    {
        $empresaId = $request->input('empresa_id');
        $userId = $request->user()->id;

        $respostas = RespostaRapida::where('empresa_id', $empresaId)
            ->where('ativa', true)
            ->where(function ($query) use ($userId) {
                $query->where('compartilhada', true)
                    ->orWhere('user_id', $userId);
            })
            ->orderBy('ordem')
            ->orderBy('titulo')
            ->get();

        return response()->json([
            'respostas' => $respostas->map(function ($resposta) {
                return [
                    'id' => $resposta->id,
                    'titulo' => $resposta->titulo,
                    'atalho' => $resposta->atalho,
                    'conteudo' => $resposta->conteudo,
                    'e_html' => $resposta->e_html,
                    'ativo' => $resposta->ativa,
                    'compartilhada' => $resposta->compartilhada,
                    'ordem' => $resposta->ordem,
                    'eh_pessoal' => $resposta->ehPessoal(),
                ];
            }),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'atalho' => 'required|string|max:80|regex:/^\/[a-zA-Z0-9_-]+$/',
            'conteudo' => 'required|string',
            'e_html' => 'boolean',
            'compartilhada' => 'boolean',
            'ordem' => 'integer',
        ]);

        $empresaId = $request->input('empresa_id');
        $userId = $request->user()->id;
        $empresa = $request->attributes->get('empresa');
        $plano = $request->attributes->get('plano');
        $perfilUsuario = $request->attributes->get('perfil_usuario');

        if (!$this->limitePlanoServico->verificarLimiteRespostas($empresa, $plano)) {
            return response()->json([
                'message' => 'Limite de respostas rápidas atingido para o seu plano.'
            ], 422);
        }

        $compartilhada = $request->input('compartilhada', false);

        if ($compartilhada && !$plano->permite_respostas_compartilhadas) {
            return response()->json([
                'message' => 'Seu plano não permite respostas compartilhadas.'
            ], 422);
        }

        if ($compartilhada && !in_array($perfilUsuario, ['dono', 'administrador'])) {
            return response()->json([
                'message' => 'Apenas administradores podem criar respostas compartilhadas.'
            ], 403);
        }

        $atalhoExiste = RespostaRapida::where('empresa_id', $empresaId)
            ->where('atalho', $request->atalho)
            ->when(!$compartilhada, function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->exists();

        if ($atalhoExiste) {
            return response()->json([
                'message' => 'Este atalho já está em uso.'
            ], 422);
        }

        $resposta = RespostaRapida::create([
            'empresa_id' => $empresaId,
            'user_id' => $compartilhada ? null : $userId,
            'titulo' => $request->titulo,
            'atalho' => $request->atalho,
            'conteudo' => $request->conteudo,
            'e_html' => $request->input('e_html', true),
            'compartilhada' => $compartilhada,
            'ativa' => true,
            'ordem' => $request->input('ordem', 0),
        ]);

        return response()->json([
            'message' => 'Resposta rápida criada com sucesso!',
            'resposta' => $resposta,
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $empresaId = $request->input('empresa_id');

        $resposta = RespostaRapida::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('view', $resposta);

        return response()->json([
            'resposta' => $resposta,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'titulo' => 'string|max:255',
            'atalho' => 'string|max:80|regex:/^\/[a-zA-Z0-9_-]+$/',
            'conteudo' => 'string',
            'e_html' => 'boolean',
            'compartilhada' => 'boolean',
            'ordem' => 'integer',
            'ativa' => 'boolean',
        ]);

        $empresaId = $request->input('empresa_id');

        $resposta = RespostaRapida::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('update', $resposta);

        if ($request->has('atalho') && $request->atalho !== $resposta->atalho) {
            $atalhoExiste = RespostaRapida::where('empresa_id', $empresaId)
                ->where('atalho', $request->atalho)
                ->where('id', '!=', $id)
                ->exists();

            if ($atalhoExiste) {
                return response()->json([
                    'message' => 'Este atalho já está em uso.'
                ], 422);
            }
        }

        $resposta->update($request->only([
            'titulo',
            'atalho',
            'conteudo',
            'e_html',
            'compartilhada',
            'ordem',
            'ativa',
        ]));

        return response()->json([
            'message' => 'Resposta rápida atualizada com sucesso!',
            'resposta' => $resposta->fresh(),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $empresaId = $request->input('empresa_id');

        $resposta = RespostaRapida::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('delete', $resposta);

        $resposta->delete();

        return response()->json([
            'message' => 'Resposta rápida excluída com sucesso!',
        ]);
    }
}
