<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PagamentoAsaas;
use App\Services\Asaas\AsaasServico;
use App\Services\AssinaturaServico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookAsaasController extends Controller
{
    public function __construct(
        private AsaasServico $asaasServico,
        private AssinaturaServico $assinaturaServico
    ) {}

    public function handle(Request $request)
    {
        $token = $request->header('asaas-access-token') ?? $request->input('token');

        if (!$this->asaasServico->validarWebhook($token)) {
            Log::warning('Webhook Asaas com token inválido', [
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'message' => 'Token inválido.'
            ], 401);
        }

        $evento = $request->input('event');
        $pagamentoData = $request->input('payment');

        Log::info('Webhook Asaas recebido', [
            'evento' => $evento,
            'pagamento_id' => $pagamentoData['id'] ?? null,
        ]);

        if (!$pagamentoData || !isset($pagamentoData['id'])) {
            return response()->json([
                'message' => 'Dados do pagamento não encontrados.'
            ], 400);
        }

        $pagamento = PagamentoAsaas::where('asaas_pagamento_id', $pagamentoData['id'])->first();

        if (!$pagamento) {
            Log::warning('Pagamento não encontrado no webhook', [
                'asaas_pagamento_id' => $pagamentoData['id'],
            ]);

            return response()->json([
                'message' => 'Pagamento não encontrado.'
            ], 404);
        }

        $statusAntigo = $pagamento->status;

        $pagamento->update([
            'status' => $pagamentoData['status'],
            'payload_webhook' => array_merge(
                $pagamento->payload_webhook ?? [],
                [[
                    'evento' => $evento,
                    'data' => now()->toIso8601String(),
                    'payload' => $pagamentoData,
                ]]
            ),
        ]);

        switch ($evento) {
            case 'PAYMENT_RECEIVED':
            case 'PAYMENT_CONFIRMED':
                if (!in_array($statusAntigo, ['RECEIVED', 'CONFIRMED'])) {
                    $this->assinaturaServico->ativarAssinatura($pagamento);
                }
                break;

            case 'PAYMENT_OVERDUE':
                if ($pagamento->assinatura) {
                    $this->assinaturaServico->vencerAssinatura($pagamento->assinatura);
                }
                break;

            case 'PAYMENT_DELETED':
            case 'PAYMENT_REFUNDED':
                if ($pagamento->assinatura) {
                    $this->assinaturaServico->cancelarAssinatura($pagamento->assinatura);
                }
                break;
        }

        return response()->json([
            'message' => 'Webhook processado com sucesso.'
        ]);
    }
}
