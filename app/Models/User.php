<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'ativo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ativo' => 'boolean',
        ];
    }

    public function empresas(): BelongsToMany
    {
        return $this->belongsToMany(Empresa::class, 'usuarios_empresas')
            ->withPivot('perfil', 'ativo')
            ->withTimestamps();
    }

    public function usuariosEmpresas(): HasMany
    {
        return $this->hasMany(UsuarioEmpresa::class);
    }

    public function respostasRapidas(): HasMany
    {
        return $this->hasMany(RespostaRapida::class);
    }

    public function assinaturasEmail(): HasMany
    {
        return $this->hasMany(AssinaturaEmail::class);
    }
}
