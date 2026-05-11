<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Se for rota admin, redireciona para admin.login
            if ($request->is('admin/*')) {
                return route('admin.login');
            }
            
            // Caso contrário, redireciona para painel.login
            return route('painel.login');
        }
        
        return null;
    }
}
