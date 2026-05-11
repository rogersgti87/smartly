# 🔐 Área Administrativa - Smartly

## Visão Geral

A área administrativa é um painel web onde o **super administrador** pode:

- 📊 Ver estatísticas do sistema
- 🏢 Gerenciar empresas (criar, editar, ativar, desativar)
- 👥 Gerenciar usuários (criar, editar, vincular a empresas)
- 📈 Acompanhar assinaturas e planos

## 🚀 Acesso Rápido

### URL

**Laragon:**
```
https://smartly.local:8000/admin/login
```

**artisan serve:**
```
http://localhost:8000/admin/login
```

### Credenciais Padrão

```
Email: admin@smartly.com
Senha: admin123
```

⚠️ **IMPORTANTE**: Altere a senha em produção!

## 📋 Funcionalidades

### 1. Dashboard

**URL**: `/admin/dashboard`

Exibe:
- Total de empresas (ativas e inativas)
- Total de usuários
- Total de assinaturas ativas
- Total de respostas cadastradas
- Lista de empresas recentes
- Lista de usuários recentes

### 2. Gerenciar Empresas

**URL**: `/admin/empresas`

#### Listar Empresas
- Ver todas as empresas cadastradas
- Filtrar por nome ou CNPJ
- Filtrar por status (ativas/inativas)
- Ver plano atual de cada empresa
- Ver quantidade de usuários

#### Criar Nova Empresa
1. Clique em "+ Nova Empresa"
2. Preencha:
   - Nome da empresa
   - CNPJ (opcional)
   - Plano inicial
3. Clique em "Salvar Empresa"

Ao criar, automaticamente:
- Empresa fica ativa
- Assinatura é criada e ativada
- Próximo vencimento: 30 dias

#### Editar Empresa
- Alterar nome
- Alterar CNPJ
- Ativar/Desativar empresa
- Ver assinatura atual
- Ver usuários vinculados

#### Ativar/Desativar Empresa
- Botão direto na listagem
- Empresa inativa: usuários não conseguem fazer login

### 3. Gerenciar Usuários

**URL**: `/admin/usuarios`

#### Listar Usuários
- Ver todos os usuários (exceto admins)
- Filtrar por nome ou e-mail
- Filtrar por empresa
- Ver empresas vinculadas

#### Criar Novo Usuário
1. Clique em "+ Novo Usuário"
2. Preencha:
   - Nome completo
   - E-mail (único)
   - Senha (mínimo 6 caracteres)
   - Empresa
   - Perfil (Usuário ou Admin da empresa)
3. Clique em "Salvar Usuário"

**Perfis:**
- **Usuário**: Acesso normal à extensão
- **Admin (Empresa)**: Pode gerenciar outros usuários da mesma empresa (futuro)

#### Editar Usuário
- Alterar nome
- Alterar e-mail
- Alterar senha (deixe em branco para não alterar)
- Ver empresas vinculadas

#### Excluir Usuário
- Botão "Excluir" na listagem
- Confirmação obrigatória
- Remove vínculos com empresas

## 🔒 Segurança

### Middleware `IsAdmin`

Todas as rotas administrativas são protegidas pelo middleware `is.admin`:

```php
protected $middlewareAliases = [
    'is.admin' => \App\Http\Middleware\IsAdmin::class,
];
```

### Regras

1. **Usuário deve estar autenticado**
   - Caso contrário, redireciona para `/admin/login`

2. **Usuário deve ter `is_admin = true`**
   - Caso contrário, erro 403

3. **Não é possível:**
   - Editar administradores via interface
   - Excluir administradores
   - Usuários comuns acessarem área admin

## 📊 Estrutura do Banco de Dados

### Campo `is_admin` na tabela `users`

```sql
ALTER TABLE users ADD COLUMN is_admin BOOLEAN DEFAULT FALSE;
```

- `false` (padrão): Usuário comum
- `true`: Administrador do sistema

## 🎨 Interface

### Design

- **Gradiente**: #667eea → #764ba2
- **Tema**: Moderno, limpo, profissional
- **Responsivo**: Funciona em desktop e tablet
- **Componentes**:
  - Cards com sombra
  - Tabelas organizadas
  - Botões coloridos
  - Badges de status
  - Formulários simples

### Navegação

```
Header:
  - Logo "🚀 Smartly Admin"
  - Nome do usuário logado
  - Botão "Sair"

Menu:
  - 📊 Dashboard
  - 🏢 Empresas
  - 👥 Usuários

Footer:
  - Copyright
```

## 🧪 Testar Agora (5 minutos)

### 1. Acessar o Painel

```powershell
# Iniciar Laravel (se não estiver rodando)
cd C:\laragon\www\smartly
php artisan serve
```

Abra: http://localhost:8000/admin/login

### 2. Fazer Login

```
Email: admin@smartly.com
Senha: admin123
```

### 3. Ver Dashboard

- Veja as estatísticas
- Clique nas empresas recentes
- Clique nos usuários recentes

### 4. Criar Uma Empresa

1. Menu → **🏢 Empresas**
2. Clique **"+ Nova Empresa"**
3. Preencha:
   - Nome: `Empresa Teste Admin`
   - CNPJ: `12.345.678/0001-99`
   - Plano: `Profissional`
4. Clique **"Salvar Empresa"**
5. ✅ Empresa criada!

### 5. Criar Um Usuário

1. Menu → **👥 Usuários**
2. Clique **"+ Novo Usuário"**
3. Preencha:
   - Nome: `João da Silva`
   - E-mail: `joao@empresateste.com`
   - Senha: `123456`
   - Empresa: `Empresa Teste Admin`
   - Perfil: `Usuário`
4. Clique **"Salvar Usuário"**
5. ✅ Usuário criado!

### 6. Testar Login do Novo Usuário

1. **Logout** do admin
2. **Login** na extensão Chrome:
   - Email: `joao@empresateste.com`
   - Senha: `123456`
3. ✅ Deve funcionar!

## 📁 Arquivos Criados

### Controllers
- `app/Http/Controllers/Web/AdminLoginController.php`
- `app/Http/Controllers/Web/AdminDashboardController.php`
- `app/Http/Controllers/Web/AdminEmpresaController.php`
- `app/Http/Controllers/Web/AdminUsuarioController.php`

### Middleware
- `app/Http/Middleware/IsAdmin.php`

### Views
- `resources/views/admin/layout.blade.php` (layout base)
- `resources/views/admin/login.blade.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/empresas/index.blade.php`
- `resources/views/admin/empresas/create.blade.php`
- `resources/views/admin/empresas/edit.blade.php`
- `resources/views/admin/usuarios/index.blade.php`
- `resources/views/admin/usuarios/create.blade.php`
- `resources/views/admin/usuarios/edit.blade.php`

### Rotas
- `routes/web.php` (rotas web admin)

### Migration
- `database/migrations/2026_05_10_082835_add_is_admin_to_users_table.php`

### Seeder
- `database/seeders/AdminSeeder.php`

## 🔐 Criar Novos Admins

### Via Seeder (Desenvolvimento)

Edite `database/seeders/AdminSeeder.php`:

```php
User::create([
    'name' => 'Novo Admin',
    'email' => 'novoadmin@smartly.com',
    'is_admin' => true,
    'password' => Hash::make('senha123'),
    'email_verified_at' => now(),
]);
```

Rode:
```bash
php artisan db:seed --class=AdminSeeder
```

### Via Tinker (Produção)

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Novo Admin',
    'email' => 'novoadmin@smartly.com',
    'is_admin' => true,
    'password' => Hash::make('senha_segura_aqui'),
    'email_verified_at' => now(),
]);
```

### Via SQL Direto

```sql
INSERT INTO users (name, email, is_admin, password, email_verified_at, created_at, updated_at) 
VALUES (
    'Novo Admin', 
    'novoadmin@smartly.com', 
    1, 
    '$2y$10$...hash_aqui...', 
    NOW(), 
    NOW(), 
    NOW()
);
```

## ⚙️ Configurações

### Sessão de Login

Por padrão, sessão expira em 120 minutos (2 horas).

Alterar em `config/session.php`:

```php
'lifetime' => 120, // minutos
```

### Remember Me

Checkbox "Lembrar-me" mantém sessão por 2 semanas.

## 🐛 Troubleshooting

### Erro 403: "Acesso negado"
- Verifique se usuário tem `is_admin = true`
- Rode: `php artisan tinker`
  ```php
  User::where('email', 'admin@smartly.com')->update(['is_admin' => true]);
  ```

### Erro 404 nas rotas
- Limpar cache de rotas:
  ```bash
  php artisan route:clear
  php artisan route:cache
  ```

### CSRF Token Mismatch
- Limpar cache:
  ```bash
  php artisan cache:clear
  php artisan config:clear
  ```

### Sessão não persiste
- Verifique se `APP_KEY` está definido no `.env`
- Rode: `php artisan key:generate`

## 📊 Relatórios Futuros

Funcionalidades planejadas:

- [ ] Gráficos de crescimento
- [ ] Exportar relatórios (PDF, Excel)
- [ ] Filtros avançados por período
- [ ] Log de ações dos admins
- [ ] Estatísticas de uso por empresa
- [ ] Respostas mais usadas
- [ ] Usuários mais ativos

## 🎯 Próximos Passos

1. **Alterar senha do admin**
   - Login → Implementar rota de troca de senha

2. **Avatar dos usuários**
   - Upload de foto de perfil

3. **Logs de auditoria**
   - Registrar todas as ações administrativas

4. **Permissões granulares**
   - Super admin vs Admin vs Moderador

5. **API para mobile**
   - Acesso via app mobile (futuro)

---

**Versão**: 1.0.0  
**Última atualização**: Maio 2026  
**Acesso**: https://smartly.local:8000/admin/login
