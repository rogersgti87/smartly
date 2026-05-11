<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespostaRapida extends Model
{
    use HasFactory;

    protected $table = 'respostas_rapidas';

    protected $fillable = [
        'empresa_id',
        'user_id',
        'titulo',
        'atalho',
        'conteudo',
        'e_html',
        'compartilhada',
        'ativa',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'e_html' => 'boolean',
            'compartilhada' => 'boolean',
            'ativa' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ehPessoal(): bool
    {
        return !is_null($this->user_id) && !$this->compartilhada;
    }

    public function ehCompartilhada(): bool
    {
        return $this->compartilhada;
    }
}
