<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClienteAsaas;
use App\Models\PagamentoAsaas;
use App\Models\Plano;
use App\Services\Asaas\AsaasServico;
use App\Services\AssinaturaServico;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssinaturaController extends Controller
{
    public function __construct(
        private AsaasServico $asaasServico,
        private AssinaturaServico $assinaturaServico
    ) {}

    public function show(Request $request)
    {
        $empresa = $request->attributes->get('empresa');
        
        $assinatura = $empresa->assinaturaAtiva()->with('plano')->first();

        if (!$assinatura) {
            return response()->json([
                'message' => 'Nenhuma assinatura ativa encontrada.',
                'assinatura' => null,
            ]);
        }

        return response()->json([
            'assinatura' => [
                'status' => $assinatura->status,
                'plano' => [
                    'id' => $assinatura->plano->id,
                    'nome' => $assinatura->plano->nome,
                    'valor' => $assinatura->plano->valor,
                ],
                'data_inicio' => $assinatura->data_inicio?->format('Y-m-d'),
                'data_fim' => $assinatura->data_fim?->format('Y-m-d'),
                'proximo_vencimento' => $assinatura->proximo_vencimento?->format('Y-m-d'),
            ],
        ]);
    }

    public function checkoutPix(Request $request)
    {
        $request->validate([
            'plano_id' => 'required|exists:planos,id',
        ]);

        $empresa = $request->attributes->get('empresa');
        $plano = Plano::findOrFail($request->plano_id);

        try {
            DB::beginTransaction();

            $clienteAsaas = ClienteAsaas::where('empresa_id', $empresa->id)->first();

            if (!$clienteAsaas) {
                $dadosCliente = $this->asaasServico->criarCliente([
                    'nome' => $empresa->nome,
                    'email' => $empresa->email,
                    'cpf_cnpj' => $empresa->documento,
                    'telefone' => $empresa->telefone,
                ]);

                $clienteAsaas = ClienteAsaas::create([
                    'empresa_id' => $empresa->id,
                    'asaas_cliente_id' => $dadosCliente['id'],
                    'nome' => $empresa->nome,
                    'email' => $empresa->email,
                    'cpf_cnpj' => $empresa->documento,
                    'telefone' => $empresa->telefone,
                    'resposta_original' => $dadosCliente,
                ]);
            }

            $assinatura = $this->assinaturaServico->criarOuAtualizarAssinatura($empresa, $plano);

            $dataVencimento = Carbon::now()->addDays(1)->format('Y-m-d');

            $cobranca = $this->asaasServico->criarCobrancaPix([
                'cliente_id' => $clienteAsaas->asaas_cliente_id,
                'valor' => $plano->valor,
                'data_vencimento' => $dataVencimento,
                'descricao' => "Assinatura {$plano->nome} - {$empresa->nome}",
                'referencia_externa' => "PLANO-{$plano->id}-EMPRESA-{$empresa->id}",
            ]);

            $qrCode = $this->asaasServico->buscarQrCodePix($cobranca['id']);

            $pagamento = PagamentoAsaas::create([
                'empresa_id' => $empresa->id,
                'assinatura_id' => $assinatura->id,
                'asaas_pagamento_id' => $cobranca['id'],
                'asaas_cliente_id' => $clienteAsaas->asaas_cliente_id,
                'valor' => $plano->valor,
                'data_vencimento' => $dataVencimento,
                'tipo_cobranca' => 'PIX',
                'status' => 'PENDING',
                'pix_copia_cola' => $qrCode['payload'] ?? null,
                'pix_qrcode_base64' => $qrCode['encodedImage'] ?? null,
                'resposta_original' => $cobranca,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Cobrança PIX criada com sucesso!',
                'pagamento_id' => $pagamento->id,
                'status' => $pagamento->status,
                'valor' => $pagamento->valor,
                'data_vencimento' => $pagamento->data_vencimento->format('Y-m-d'),
                'pix_copia_cola' => $pagamento->pix_copia_cola,
                'pix_qrcode_base64' => $pagamento->pix_qrcode_base64,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erro ao criar checkout PIX', [
                'empresa_id' => $empresa->id,
                'plano_id' => $plano->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Erro ao criar cobrança PIX.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
