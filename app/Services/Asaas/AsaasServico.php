<?php

namespace App\Services\Asaas;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AsaasServico
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $ambiente = config('services.asaas.ambiente', 'sandbox');
        $this->apiKey = config('services.asaas.api_key');
        $this->baseUrl = $ambiente === 'producao'
            ? config('services.asaas.url_producao')
            : config('services.asaas.url_sandbox');
    }

    private function request(string $method, string $endpoint, array $data = [])
    {
        $response = Http::withHeaders([
            'access_token' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->$method($this->baseUrl . $endpoint, $data);

        if ($response->failed()) {
            Log::error('Asaas API Error', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            throw new \Exception('Erro ao comunicar com Asaas: ' . $response->body());
        }

        return $response->json();
    }

    public function criarCliente(array $dados): array
    {
        return $this->request('post', '/customers', [
            'name' => $dados['nome'],
            'email' => $dados['email'] ?? null,
            'cpfCnpj' => $dados['cpf_cnpj'] ?? null,
            'phone' => $dados['telefone'] ?? null,
            'mobilePhone' => $dados['celular'] ?? $dados['telefone'] ?? null,
        ]);
    }

    public function criarCobrancaPix(array $dados): array
    {
        return $this->request('post', '/payments', [
            'customer' => $dados['cliente_id'],
            'billingType' => 'PIX',
            'value' => $dados['valor'],
            'dueDate' => $dados['data_vencimento'],
            'description' => $dados['descricao'] ?? null,
            'externalReference' => $dados['referencia_externa'] ?? null,
        ]);
    }

    public function buscarPagamento(string $pagamentoId): array
    {
        return $this->request('get', "/payments/{$pagamentoId}");
    }

    public function buscarQrCodePix(string $pagamentoId): array
    {
        return $this->request('get', "/payments/{$pagamentoId}/pixQrCode");
    }

    public function cancelarPagamento(string $pagamentoId): array
    {
        return $this->request('delete', "/payments/{$pagamentoId}");
    }

    public function validarWebhook(string $token): bool
    {
        $tokenEsperado = config('services.asaas.webhook_token');
        
        return !empty($tokenEsperado) && hash_equals($tokenEsperado, $token);
    }
}
