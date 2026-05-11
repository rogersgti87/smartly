<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plano extends Model
{
    use HasFactory;

    protected $table = 'planos';

    protected $fillable = [
        'nome',
        'slug',
        'valor',
        'limite_usuarios',
        'limite_respostas',
        'limite_assinaturas_email',
        'permite_respostas_compartilhadas',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'limite_usuarios' => 'integer',
            'limite_respostas' => 'integer',
            'limite_assinaturas_email' => 'integer',
            'permite_respostas_compartilhadas' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }
}
