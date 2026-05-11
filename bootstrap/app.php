<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

    $middleware->alias([
        'empresa.ativa' => \App\Http\Middleware\GarantirEmpresaAtiva::class,
        'assinatura.ativa' => \App\Http\Middleware\GarantirAssinaturaAtiva::class,
    ]);
        
        // Redirecionar para painel.login quando não autenticado
        $middleware->redirectGuestsTo(fn ($request) => 
            $request->is('admin/*') ? route('admin.login') : route('painel.login')
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
