# 🚀 Smartly - Respostas Rápidas para Webmail

Sistema SaaS de gerenciamento de respostas rápidas para webmail (Gmail, Outlook, etc.) com integração via extensão Chrome.

## 📋 Componentes do Projeto

### 🎯 Extensão Chrome (Principal)
- Interface de usuário principal
- Login direto
- Gerenciamento de respostas
- Inserção automática no webmail
- **Localização**: `extensao/`

### 🔧 Backend Laravel
- API REST
- Autenticação (Laravel Sanctum)
- CRUD de respostas rápidas
- Multi-tenancy (empresas)
- Integração Asaas PIX

## 🚀 Instalação Rápida

### 1. Backend (Laravel)

```powershell
# Instalar dependências
composer install

# Configurar .env
cp .env.example .env
# Configure: DB, APP_KEY, ASAAS_API_KEY

# Rodar migrations e seeders
php artisan migrate --seed

# Iniciar servidor
php artisan serve
```

**Ou use o Laragon:**
- Start All
- API em: `https://smartly.local:8000/api`

### 2. Extensão Chrome

1. Abra `chrome://extensions/`
2. Ative **"Modo do desenvolvedor"**
3. Clique **"Carregar sem compactação"**
4. Selecione a pasta: `extensao/`
5. **Pronto!**

## 📖 Como Usar

### Primeiro Acesso

1. **Criar usuário** (via seeder ou API):
   ```powershell
   php artisan db:seed --class=UsuarioTesteSeeder
   ```
   Usuários criados:
   - teste@teste.com / 123456
   - teste2@teste.com / 123456

2. **Login na extensão**:
   - Clique no ícone da extensão
   - Digite email e senha
   - Clique "Entrar"
   - Aguarde sincronização automática

3. **Usar no Gmail**:
   - Abra Gmail → "Escrever"
   - Pressione `Ctrl + Espaço`
   - Selecione a resposta
   - Ou digite `/atalho + Tab`

## ⌨️ Atalhos

| Ação | Atalho |
|------|--------|
| Abrir menu de respostas | `Ctrl + Espaço` |
| Inserir via atalho direto | `/atalho + Tab` |
| Navegar no menu | `↑` / `↓` |
| Selecionar resposta | `Enter` |
| Fechar menu | `Esc` |

## 🏗️ Estrutura do Projeto

```
smartly/
├── app/                    # Laravel App
│   ├── Http/Controllers/   # API Controllers
│   ├── Models/             # Eloquent Models
│   ├── Services/           # Business Logic
│   └── Policies/           # Authorization
├── database/
│   ├── migrations/         # Database Schema
│   └── seeders/            # Dados Iniciais
├── routes/
│   └── api.php             # API Routes
├── extensao/               # Chrome Extension
│   ├── manifest.json       # Extension Config
│   ├── popup.html          # Login Interface
│   ├── popup.js            # Login Logic
│   ├── content.js          # Gmail Integration
│   └── content.css         # Styles
└── docs/                   # Documentação

```

## 🔐 API Endpoints

### Autenticação
- `POST /api/autenticacao/login` - Login
- `POST /api/autenticacao/cadastro` - Cadastro
- `POST /api/autenticacao/sair` - Logout

### Respostas Rápidas
- `GET /api/respostas-rapidas` - Listar
- `POST /api/respostas-rapidas` - Criar
- `PUT /api/respostas-rapidas/{id}` - Editar
- `DELETE /api/respostas-rapidas/{id}` - Excluir

### Assinaturas de Email
- `GET /api/assinaturas-email` - Listar
- `POST /api/assinaturas-email` - Criar
- `PUT /api/assinaturas-email/{id}` - Editar
- `DELETE /api/assinaturas-email/{id}` - Excluir

### Planos e Assinaturas
- `GET /api/planos` - Listar planos
- `GET /api/assinatura` - Ver assinatura atual
- `POST /api/assinatura/checkout-pix` - Gerar cobrança PIX

## 🎨 Recursos

### ✅ Implementado
- Login direto na extensão
- CRUD de respostas rápidas
- Inserção automática no Gmail/Outlook
- Atalhos de teclado
- Menu dropdown inteligente
- Multi-tenancy
- Autenticação JWT
- Middlewares de validação
- Policies de autorização

### 🔄 Funcionalidades Backend
- Sistema de planos (Básico, Profissional, Empresa)
- Integração Asaas PIX
- Webhooks de pagamento
- Controle de limites por plano
- Variáveis dinâmicas em templates

## 🛠️ Tecnologias

### Backend
- Laravel 12
- PHP 8.2+
- MySQL/MariaDB
- Laravel Sanctum (Auth)
- Guzzle (HTTP Client)

### Extensão
- Vanilla JavaScript
- Chrome Extension API (Manifest V3)
- HTML5/CSS3

## 📚 Documentação

- `EXTENSAO_STANDALONE.md` - Guia da extensão standalone
- `ATALHOS_EXTENSAO.md` - Todos os atalhos
- `DEBUG_EXTENSAO.md` - Como debugar problemas
- `TESTAR_EXTENSAO_CHROME.md` - Guia de testes
- `docs/` - Documentação completa do projeto

## 🔧 Configuração da API

### .env importante

```env
APP_URL=https://smartly.local:8000
DB_DATABASE=smartly
DB_USERNAME=root
DB_PASSWORD=

# Asaas (opcional para pagamentos)
ASAAS_API_KEY=sua_key_aqui
ASAAS_SANDBOX=true
```

### Extensão

A URL da API está em `extensao/popup.js`:
```javascript
const API_BASE_URL = 'https://smartly.local:8000/api';
```

Altere se necessário para:
- `http://localhost:8000/api` (artisan serve)
- `https://smartly.test/api` (Laragon virtual host)

## 🐛 Troubleshooting

### Extensão não conecta
1. Verifique se Laravel está rodando
2. Teste a API: `https://smartly.local:8000/api`
3. Verifique console do Chrome (F12)

### Login falha
1. Verifique credenciais
2. Rode seeders: `php artisan db:seed`
3. Veja logs: `storage/logs/laravel.log`

### Respostas não aparecem
1. Faça login na extensão
2. Clique "Sincronizar Respostas"
3. Verifique se tem respostas cadastradas

## 📝 Licença

Este projeto é privado e proprietário.

## 👨‍💻 Desenvolvimento

```powershell
# Limpar cache Laravel
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Recriar banco de dados
php artisan migrate:fresh --seed

# Ver rotas
php artisan route:list

# Verificar usuário
php artisan usuario:verificar teste@teste.com
```

## ✨ Recursos Principais

### ✅ Implementado

- **Login direto na extensão** - Email e senha, permanente
- **CRUD completo de respostas** - Criar, editar, listar, excluir
- **Suporte a HTML** - Respostas formatadas com HTML
- **Inserção automática** - Ctrl+Espaço ou /atalho+Tab
- **Sincronização** - Manual ou automática após login
- **Multi-tenancy** - Empresas isoladas
- **Sistema de planos** - Básico, Profissional, Empresa
- **Autenticação JWT** - Laravel Sanctum
- **Políticas de autorização** - Respostas por usuário/empresa

### 🎯 Próximos Passos

1. **Painel Web** - Interface Laravel para gerenciar respostas
2. **Sincronização automática** - Buscar respostas periodicamente
3. **Compartilhamento** - Respostas compartilhadas na empresa
4. **Estatísticas** - Uso de respostas, mais usadas, etc.
5. **Variáveis dinâmicas** - {nome}, {email}, {data}, etc.
6. **Categorias** - Organizar respostas por categoria
7. **Favoritos** - Marcar respostas mais usadas
8. **Editor WYSIWYG** - Editor visual para HTML

## 📧 Suporte

Para dúvidas ou problemas:
1. Veja a documentação em `docs/`
2. Verifique os arquivos MD de debug
3. Consulte os logs do Laravel

---

**Versão**: 1.0.0  
**Última atualização**: Maio 2026
