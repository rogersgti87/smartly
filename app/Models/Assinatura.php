<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assinatura extends Model
{
    use HasFactory;

    protected $table = 'assinaturas';

    protected $fillable = [
        'empresa_id',
        'plano_id',
        'status',
        'data_inicio',
        'data_fim',
        'proximo_vencimento',
        'asaas_cliente_id',
        'asaas_assinatura_id',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
            'proximo_vencimento' => 'date',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class);
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(PagamentoAsaas::class);
    }

    public function estaAtiva(): bool
    {
        return $this->status === 'ativa';
    }

    public function estaVencida(): bool
    {
        return in_array($this->status, ['vencida', 'expirada', 'cancelada']);
    }
}
