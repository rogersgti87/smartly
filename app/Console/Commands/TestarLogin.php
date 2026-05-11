<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestarLogin extends Command
{
    protected $signature = 'login:testar {email} {senha}';
    protected $description = 'Testa o fluxo de login completo';

    public function handle()
    {
        $email = $this->argument('email');
        $senha = $this->argument('senha');
        
        $this->info("=== TESTANDO LOGIN ===");
        $this->line("Email: {$email}");

        // 1. Buscar usuário
        $user = User::where('email', $email)
            ->where('ativo', true)
            ->first();

        if (!$user) {
            $this->error("❌ Usuário não encontrado ou inativo");
            return 1;
        }
        $this->info("✅ Usuário encontrado: {$user->name}");

        // 2. Verificar senha
        if (!Hash::check($senha, $user->password)) {
            $this->error("❌ Senha incorreta");
            return 1;
        }
        $this->info("✅ Senha correta");

        // 3. Buscar relacionamento com empresa
        $this->info("\n=== BUSCANDO RELACIONAMENTO ===");
        
        $usuarioEmpresa = $user->usuariosEmpresas()
            ->where('ativo', true)
            ->with(['empresa'])
            ->first();

        if (!$usuarioEmpresa) {
            $this->error("❌ Nenhum relacionamento ativo encontrado");
            return 1;
        }
        
        $this->info("✅ Relacionamento encontrado:");
        $this->line("  - Empresa: {$usuarioEmpresa->empresa->nome}");
        $this->line("  - Perfil: {$usuarioEmpresa->perfil}");

        // 4. Tentar buscar com assinaturaAtiva
        $this->info("\n=== TESTANDO COM ASSINATURA ===");
        
        try {
            $usuarioEmpresaComAssinatura = $user->usuariosEmpresas()
                ->where('ativo', true)
                ->with(['empresa.assinaturaAtiva.plano'])
                ->first();

            if ($usuarioEmpresaComAssinatura) {
                $this->info("✅ Relacionamento com assinatura carregado");
                
                if ($usuarioEmpresaComAssinatura->empresa->assinaturaAtiva) {
                    $this->line("  - Assinatura: {$usuarioEmpresaComAssinatura->empresa->assinaturaAtiva->status}");
                    $this->line("  - Plano: {$usuarioEmpresaComAssinatura->empresa->assinaturaAtiva->plano->nome}");
                } else {
                    $this->warn("⚠️  Empresa sem assinatura ativa");
                }
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao carregar assinatura: " . $e->getMessage());
            return 1;
        }

        $this->info("\n✅ LOGIN SERIA BEM-SUCEDIDO!");
        return 0;
    }
}
