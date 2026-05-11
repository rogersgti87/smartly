<?php

return [
    'asaas' => [
        'ambiente' => env('ASAAS_AMBIENTE', 'sandbox'),
        'api_key' => env('ASAAS_API_KEY'),
        'url_sandbox' => env('ASAAS_URL_SANDBOX', 'https://sandbox.asaas.com/api/v3'),
        'url_producao' => env('ASAAS_URL_PRODUCAO', 'https://api.asaas.com/v3'),
        'webhook_token' => env('ASAAS_WEBHOOK_TOKEN'),
    ],
];
