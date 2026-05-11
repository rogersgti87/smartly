<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GarantirAssinaturaAtiva
{
    public function handle(Request $request, Closure $next): Response
    {
        $empresa = $request->attributes->get('empresa');

        if (!$empresa) {
            return response()->json([
                'message' => 'Empresa não identificada.'
            ], 403);
        }

        $assinatura = $empresa->assinaturaAtiva()->first();

        if (!$assinatura) {
            return response()->json([
                'message' => 'Nenhuma assinatura ativa encontrada.',
                'codigo' => 'ASSINATURA_NAO_ENCONTRADA'
            ], 402);
        }

        if ($assinatura->estaVencida()) {
            return response()->json([
                'message' => 'Assinatura vencida. Renove para continuar usando o sistema.',
                'codigo' => 'ASSINATURA_VENCIDA',
                'assinatura' => [
                    'status' => $assinatura->status,
                    'plano' => $assinatura->plano->nome,
                    'data_fim' => $assinatura->data_fim?->format('Y-m-d'),
                ]
            ], 402);
        }

        $request->attributes->set('assinatura', $assinatura);
        $request->attributes->set('plano', $assinatura->plano);

        return $next($request);
    }
}
