<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagamentoAsaas extends Model
{
    use HasFactory;

    protected $table = 'pagamentos_asaas';

    protected $fillable = [
        'empresa_id',
        'assinatura_id',
        'asaas_pagamento_id',
        'asaas_cliente_id',
        'valor',
        'data_vencimento',
        'tipo_cobranca',
        'status',
        'pix_copia_cola',
        'pix_qrcode_base64',
        'resposta_original',
        'payload_webhook',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'data_vencimento' => 'date',
            'resposta_original' => 'array',
            'payload_webhook' => 'array',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function assinatura(): BelongsTo
    {
        return $this->belongsTo(Assinatura::class);
    }

    public function estaPago(): bool
    {
        return in_array($this->status, ['RECEIVED', 'CONFIRMED']);
    }

    public function estaPendente(): bool
    {
        return $this->status === 'PENDING';
    }
}
