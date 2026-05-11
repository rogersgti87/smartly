<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed do usuário administrador padrão.
     */
    public function run(): void
    {
        // Verificar se já existe admin
        $adminExistente = User::where('is_admin', true)->first();
        
        if ($adminExistente) {
            $this->command->info('Administrador já existe: ' . $adminExistente->email);
            return;
        }

        // Criar usuário administrador
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@smartly.com',
            'is_admin' => true,
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Administrador criado com sucesso!');
        $this->command->info('   Email: admin@smartly.com');
        $this->command->info('   Senha: admin123');
        $this->command->warn('   ⚠️  ALTERE A SENHA EM PRODUÇÃO!');
    }
}
