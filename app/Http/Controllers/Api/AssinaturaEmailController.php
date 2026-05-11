<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssinaturaEmail;
use App\Services\LimitePlanoServico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class AssinaturaEmailController extends Controller
{
    public function __construct(
        private LimitePlanoServico $limitePlanoServico
    ) {}

    public function index(Request $request)
    {
        $empresaId = $request->input('empresa_id');
        $userId = $request->user()->id;

        $assinaturas = AssinaturaEmail::where('empresa_id', $empresaId)
            ->where('user_id', $userId)
            ->where('ativa', true)
            ->orderBy('padrao', 'desc')
            ->orderBy('titulo')
            ->get();

        return response()->json([
            'assinaturas' => $assinaturas->map(function ($assinatura) {
                return [
                    'id' => $assinatura->id,
                    'titulo' => $assinatura->titulo,
                    'conteudo_html' => $assinatura->conteudo_html,
                    'padrao' => $assinatura->padrao,
                ];
            }),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'conteudo_html' => 'required|string',
            'padrao' => 'boolean',
        ]);

        $empresaId = $request->input('empresa_id');
        $userId = $request->user()->id;
        $empresa = $request->attributes->get('empresa');
        $plano = $request->attributes->get('plano');

        if (!$this->limitePlanoServico->verificarLimiteAssinaturasEmail($empresa, $plano)) {
            return response()->json([
                'message' => 'Limite de assinaturas de e-mail atingido para o seu plano.'
            ], 422);
        }

        $padrao = $request->input('padrao', false);

        DB::beginTransaction();

        try {
            if ($padrao) {
                AssinaturaEmail::where('empresa_id', $empresaId)
                    ->where('user_id', $userId)
                    ->update(['padrao' => false]);
            }

            $assinatura = AssinaturaEmail::create([
                'empresa_id' => $empresaId,
                'user_id' => $userId,
                'titulo' => $request->titulo,
                'conteudo_html' => $request->conteudo_html,
                'padrao' => $padrao,
                'ativa' => true,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Assinatura de e-mail criada com sucesso!',
                'assinatura' => $assinatura,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function show(Request $request, int $id)
    {
        $empresaId = $request->input('empresa_id');

        $assinatura = AssinaturaEmail::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('view', $assinatura);

        return response()->json([
            'assinatura' => $assinatura,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'titulo' => 'string|max:255',
            'conteudo_html' => 'string',
            'padrao' => 'boolean',
            'ativa' => 'boolean',
        ]);

        $empresaId = $request->input('empresa_id');
        $userId = $request->user()->id;

        $assinatura = AssinaturaEmail::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('update', $assinatura);

        DB::beginTransaction();

        try {
            if ($request->has('padrao') && $request->padrao) {
                AssinaturaEmail::where('empresa_id', $empresaId)
                    ->where('user_id', $userId)
                    ->where('id', '!=', $id)
                    ->update(['padrao' => false]);
            }

            $assinatura->update($request->only([
                'titulo',
                'conteudo_html',
                'padrao',
                'ativa',
            ]));

            DB::commit();

            return response()->json([
                'message' => 'Assinatura de e-mail atualizada com sucesso!',
                'assinatura' => $assinatura->fresh(),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy(Request $request, int $id)
    {
        $empresaId = $request->input('empresa_id');

        $assinatura = AssinaturaEmail::where('empresa_id', $empresaId)
            ->findOrFail($id);

        Gate::authorize('delete', $assinatura);

        $assinatura->delete();

        return response()->json([
            'message' => 'Assinatura de e-mail excluída com sucesso!',
        ]);
    }
}
