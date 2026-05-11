<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    public function run(): void
    {
        $planos = [
            [
                'nome' => 'Básico',
                'slug' => 'basico',
                'valor' => 19.90,
                'limite_usuarios' => 1,
                'limite_respostas' => 30,
                'limite_assinaturas_email' => 3,
                'permite_respostas_compartilhadas' => false,
                'ativo' => true,
            ],
            [
                'nome' => 'Profissional',
                'slug' => 'profissional',
                'valor' => 39.90,
                'limite_usuarios' => 3,
                'limite_respostas' => 150,
                'limite_assinaturas_email' => 10,
                'permite_respostas_compartilhadas' => true,
                'ativo' => true,
            ],
            [
                'nome' => 'Empresa',
                'slug' => 'empresa',
                'valor' => 79.90,
                'limite_usuarios' => 10,
                'limite_respostas' => 500,
                'limite_assinaturas_email' => 30,
                'permite_respostas_compartilhadas' => true,
                'ativo' => true,
            ],
        ];

        foreach ($planos as $plano) {
            Plano::updateOrCreate(
                ['slug' => $plano['slug']],
                $plano
            );
        }
    }
}
