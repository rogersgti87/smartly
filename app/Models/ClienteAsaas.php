<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClienteAsaas extends Model
{
    use HasFactory;

    protected $table = 'clientes_asaas';

    protected $fillable = [
        'empresa_id',
        'asaas_cliente_id',
        'nome',
        'email',
        'cpf_cnpj',
        'telefone',
        'resposta_original',
    ];

    protected function casts(): array
    {
        return [
            'resposta_original' => 'array',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }
}
