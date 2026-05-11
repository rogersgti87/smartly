<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nome',
        'documento',
        'email',
        'telefone',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'usuarios_empresas')
            ->withPivot('perfil', 'ativo')
            ->withTimestamps();
    }

    public function usuariosEmpresas(): HasMany
    {
        return $this->hasMany(UsuarioEmpresa::class);
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(Assinatura::class);
    }

    public function assinaturaAtiva(): HasOne
    {
        return $this->hasOne(Assinatura::class)->where('status', 'ativa');
    }

    public function respostasRapidas(): HasMany
    {
        return $this->hasMany(RespostaRapida::class);
    }

    public function assinaturasEmail(): HasMany
    {
        return $this->hasMany(AssinaturaEmail::class);
    }

    public function clientesAsaas(): HasMany
    {
        return $this->hasMany(ClienteAsaas::class);
    }

    public function pagamentosAsaas(): HasMany
    {
        return $this->hasMany(PagamentoAsaas::class);
    }
}
