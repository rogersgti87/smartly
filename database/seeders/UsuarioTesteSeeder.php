<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Empresa;
use App\Models\User;
use App\Models\UsuarioEmpresa;
use App\Models\Plano;
use App\Models\Assinatura;

class UsuarioTesteSeeder extends Seeder
{
    /**
     * Popula o banco com usuários de teste
     */
    public function run(): void
    {
        // Buscar o plano Básico
        $planoBasico = Plano::where('slug', 'basico')->first();
        
        if (!$planoBasico) {
            $this->command->error('Plano Básico não encontrado. Execute o PlanoSeeder primeiro.');
            return;
        }

        // Usuário 1: teste@teste.com
        $this->criarUsuarioComEmpresa(
            nome: 'Usuário Teste',
            email: 'teste@teste.com',
            senha: '123456',
            nomeEmpresa: 'Empresa Teste',
            plano: $planoBasico
        );

        // Usuário 2: teste2@teste.com
        $this->criarUsuarioComEmpresa(
            nome: 'Usuário Teste 2',
            email: 'teste2@teste.com',
            senha: '123456',
            nomeEmpresa: 'Empresa Teste 2',
            plano: $planoBasico
        );

        $this->command->info('✅ Usuários de teste criados com sucesso!');
        $this->command->info('📧 teste@teste.com / 123456');
        $this->command->info('📧 teste2@teste.com / 123456');
    }

    /**
     * Cria usuário, empresa e assinatura completa
     */
    private function criarUsuarioComEmpresa(
        string $nome,
        string $email,
        string $senha,
        string $nomeEmpresa,
        Plano $plano
    ): void {
        // Verificar se usuário já existe
        if (User::where('email', $email)->exists()) {
            $this->command->warn("⚠️  Usuário {$email} já existe. Pulando...");
            return;
        }

        // 1. Criar empresa
        $empresa = Empresa::create([
            'nome' => $nomeEmpresa,
            'ativo' => true,
        ]);

        // 2. Criar usuário
        $usuario = User::create([
            'name' => $nome,
            'email' => $email,
            'password' => Hash::make($senha),
        ]);

        // 3. Associar usuário à empresa como admin
        UsuarioEmpresa::create([
            'user_id' => $usuario->id,
            'empresa_id' => $empresa->id,
            'perfil' => 'admin',
        ]);

        // 4. Criar assinatura ativa para a empresa
        Assinatura::create([
            'empresa_id' => $empresa->id,
            'plano_id' => $plano->id,
            'status' => 'ativa',
            'data_inicio' => now(),
            'data_fim' => now()->addDays(30), // 30 dias de teste
            'proximo_vencimento' => now()->addDays(30),
        ]);

        $this->command->info("✅ Criado: {$email} | Empresa: {$nomeEmpresa} | Plano: {$plano->nome}");
    }
}
