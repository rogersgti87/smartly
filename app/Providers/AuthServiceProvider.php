<?php

namespace App\Providers;

use App\Models\AssinaturaEmail;
use App\Models\RespostaRapida;
use App\Policies\AssinaturaEmailPolicy;
use App\Policies\RespostaRapidaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        RespostaRapida::class => RespostaRapidaPolicy::class,
        AssinaturaEmail::class => AssinaturaEmailPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
