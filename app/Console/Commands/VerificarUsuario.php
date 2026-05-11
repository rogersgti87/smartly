<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UsuarioEmpresa;

class VerificarUsuario extends Command
{
    protected $signature = 'usuario:verificar {email}';
    protected $description = 'Verifica dados do usuário e relacionamentos';

    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Usuário {$email} não encontrado!");
            return 1;
        }

        $this->info("=== USUÁRIO ===");
        $this->line("ID: {$user->id}");
        $this->line("Nome: {$user->name}");
        $this->line("Email: {$user->email}");
        $this->line("Ativo: " . ($user->ativo ? 'Sim' : 'Não'));

        $this->info("\n=== RELACIONAMENTOS USUARIO_EMPRESA ===");
        $usuariosEmpresas = UsuarioEmpresa::where('user_id', $user->id)->get();
        $this->line("Total: {$usuariosEmpresas->count()}");
        
        foreach ($usuariosEmpresas as $ue) {
            $this->line("");
            $this->line("  ID: {$ue->id}");
            $this->line("  Empresa ID: {$ue->empresa_id}");
            $this->line("  Perfil: {$ue->perfil}");
            $this->line("  Ativo: " . ($ue->ativo ? 'Sim' : 'Não'));
            if ($ue->empresa) {
                $this->line("  Nome Empresa: {$ue->empresa->nome}");
                $this->line("  Empresa Ativa: " . ($ue->empresa->ativo ? 'Sim' : 'Não'));
            }
        }

        $this->info("\n=== TESTE DE RELACIONAMENTO (COMO NO LOGIN) ===");
        $usuarioEmpresa = $user->usuariosEmpresas()->where('ativo', true)->first();
        
        if ($usuarioEmpresa) {
            $this->info("✅ Relacionamento encontrado!");
            $this->line("Empresa: {$usuarioEmpresa->empresa->nome}");
        } else {
            $this->error("❌ ERRO: Nenhum relacionamento ativo encontrado!");
        }

        return 0;
    }
}
