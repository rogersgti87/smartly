<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssinaturaEmail extends Model
{
    use HasFactory;

    protected $table = 'assinaturas_email';

    protected $fillable = [
        'empresa_id',
        'user_id',
        'titulo',
        'conteudo_html',
        'padrao',
        'ativa',
    ];

    protected function casts(): array
    {
        return [
            'padrao' => 'boolean',
            'ativa' => 'boolean',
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
}
