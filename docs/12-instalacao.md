# 12 - Instalação

## Pré-requisitos

### Servidor

- PHP 8.2 ou superior
- Composer
- MySQL 5.7+ ou MariaDB 10.3+
- Node.js 18+ e npm

### Cliente

- Windows 10 ou superior (para Electron)
- Chrome ou Edge (para extensão)

## Instalação do Backend Laravel

### 1. Clonar o Repositório

```bash
git clone https://github.com/seu-usuario/smartly.git
cd smartly
```

### 2. Instalar Dependências PHP

```bash
composer install
```

### 3. Configurar Ambiente

Copiar arquivo de configuração:

```bash
cp .env.example .env
```

Editar `.env`:

```env
APP_NAME="Smartly - Respostas Rápidas"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartly
DB_USERNAME=root
DB_PASSWORD=

ASAAS_AMBIENTE=sandbox
ASAAS_API_KEY=SUA_CHAVE_ASAAS
ASAAS_WEBHOOK_TOKEN=TOKEN_ALEATORIO_SEGURO
```

### 4. Gerar Chave da Aplicação

```bash
php artisan key:generate
```

### 5. Criar Banco de Dados

No MySQL:

```sql
CREATE DATABASE smartly CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Executar Migrations

```bash
php artisan migrate
```

### 7. Executar Seeders

```bash
php artisan db:seed
```

### 8. Criar Link para Storage

```bash
php artisan storage:link
```

### 9. Iniciar Servidor

```bash
php artisan serve
```

API disponível em: `http://localhost:8000/api`

## Instalação do Electron (Desktop App)

### 1. Instalar Dependências Node

```bash
npm install
```

### 2. Configurar API Base URL

Criar arquivo `.env` na raiz (se não existir):

```env
API_BASE_URL=http://localhost:8000/api
```

### 3. Executar em Desenvolvimento

```bash
npm run electron:dev
```

### 4. Gerar Instalador

```bash
npm run electron:build
```

Instalador será gerado em `dist/`.

## Instalação da Extensão Chrome

### 1. Abrir Chrome

Acessar: `chrome://extensions/`

### 2. Ativar Modo Desenvolvedor

Clicar no botão "Modo do desenvolvedor" no canto superior direito.

### 3. Carregar Extensão

1. Clicar em "Carregar sem compactação"
2. Selecionar a pasta `extensao/` do projeto
3. Extensão será instalada

### 4. Fixar na Barra

Clicar no ícone de extensões e fixar "Smartly".

## Configuração do Asaas

### 1. Criar Conta

Acessar: https://www.asaas.com/

### 2. Obter Chave da API

**Sandbox:**
1. Ir em Configurações > Integrações
2. Copiar "Chave de API (Sandbox)"

**Produção:**
1. Ativar conta comercial
2. Copiar "Chave de API (Produção)"

### 3. Configurar Webhook

**URL do Webhook:**
```
https://seu-dominio.com.br/api/webhooks/asaas
```

**Eventos para cadastrar:**
- PAYMENT_CREATED
- PAYMENT_RECEIVED
- PAYMENT_CONFIRMED
- PAYMENT_OVERDUE
- PAYMENT_DELETED
- PAYMENT_REFUNDED

**Token de Validação:**
Gerar um token aleatório seguro e colocar em:
- `.env` do Laravel: `ASAAS_WEBHOOK_TOKEN`
- Configurações do webhook no Asaas

## Teste da Instalação

### 1. Testar API

```bash
curl http://localhost:8000/api/planos
```

Deve retornar lista de planos.

### 2. Testar Cadastro

```bash
curl -X POST http://localhost:8000/api/autenticacao/cadastro \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Teste User",
    "email": "teste@email.com",
    "password": "senha123",
    "password_confirmation": "senha123",
    "empresa_nome": "Empresa Teste"
  }'
```

Deve retornar token de autenticação.

### 3. Testar Electron

1. Abrir aplicativo
2. Fazer login
3. Verificar se fica no tray

### 4. Testar Extensão

1. Abrir Gmail ou Outlook
2. Clicar no botão "Respostas" (canto inferior direito)
3. Verificar se painel lateral abre

## Problemas Comuns

### Erro: `SQLSTATE[HY000] [2002] Connection refused`

**Solução:** Verificar se MySQL está rodando:

```bash
# Windows (Laragon)
# Abrir Laragon e iniciar MySQL

# Linux
sudo service mysql start
```

### Erro: `Class 'Illuminate\Support\Facades\Http' not found`

**Solução:** Limpar cache:

```bash
php artisan config:clear
php artisan cache:clear
composer dump-autoload
```

### Electron não inicia

**Solução:** Reinstalar dependências:

```bash
rm -rf node_modules
npm install
```

### Extensão não carrega

**Solução:** 
1. Verificar se Manifest V3 é suportado
2. Verificar console de erros em `chrome://extensions/`
3. Recarregar extensão

### Webhook não funciona

**Solução:**
1. Usar ngrok ou similar para expor localhost
2. Verificar se token está correto
3. Verificar logs do Laravel: `storage/logs/laravel.log`
