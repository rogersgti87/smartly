<?php

use App\Http\Controllers\Api\AssinaturaController;
use App\Http\Controllers\Api\AssinaturaEmailController;
use App\Http\Controllers\Api\AutenticacaoController;
use App\Http\Controllers\Api\CadastroController;
use App\Http\Controllers\Api\EuController;
use App\Http\Controllers\Api\PlanoController;
use App\Http\Controllers\Api\RespostaRapidaController;
use App\Http\Controllers\Api\RespostaRapidaPreviewController;
use App\Http\Controllers\Api\WebhookAsaasController;
use Illuminate\Support\Facades\Route;

// Rota de teste pública
Route::get('/', function () {
    return response()->json([
        'app' => 'Smartly - Respostas Rápidas',
        'version' => '1.0.0',
        'status' => 'online',
        'endpoints' => [
            'GET /api/planos' => 'Listar planos (requer autenticação)',
            'POST /api/autenticacao/login' => 'Fazer login',
            'POST /api/autenticacao/cadastro' => 'Cadastrar usuário',
        ]
    ]);
});

Route::post('/autenticacao/login', [AutenticacaoController::class, 'login']);
Route::post('/autenticacao/cadastro', [CadastroController::class, 'store']);

Route::post('/webhooks/asaas', [WebhookAsaasController::class, 'handle']);

// Rota pública de planos (sem autenticação)
Route::get('/planos', [PlanoController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/eu', [EuController::class, 'show']);
    Route::post('/autenticacao/sair', [AutenticacaoController::class, 'sair']);

    Route::middleware(['empresa.ativa'])->group(function () {
        Route::get('/assinatura', [AssinaturaController::class, 'show']);
        Route::post('/assinatura/checkout-pix', [AssinaturaController::class, 'checkoutPix']);

        Route::middleware(['assinatura.ativa'])->group(function () {
            Route::apiResource('respostas-rapidas', RespostaRapidaController::class);
            Route::post('/respostas-rapidas/preview', [RespostaRapidaPreviewController::class, 'preview']);

            Route::apiResource('assinaturas-email', AssinaturaEmailController::class);
        });
    });
});
