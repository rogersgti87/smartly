# 📦 Instalação no Laragon - Guia Completo

## Passo 1: Usar o Composer do Laragon

Como você está usando o Laragon, o Composer e o PHP já estão instalados. Vamos usar diretamente os executáveis do Laragon.

### Instalar Dependências do Laravel

Abra o **PowerShell** ou **CMD** (não Git Bash) e execute:

```powershell
cd C:\laragon\www\smartly
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe C:\laragon\bin\composer\composer.phar install
```

## Passo 2: Copiar .env

```powershell
copy .env.example .env
```

## Passo 3: Gerar Chave da Aplicação

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan key:generate
```

## Passo 4: Configurar Banco de Dados

1. **Abrir o Laragon**
2. **Clicar em "Database" > "Open"** (abre o HeidiSQL)
3. **Criar banco de dados:**
   - Botão direito em "Unnamed" > Create new > Database
   - Nome: `smartly`
   - Charset: `utf8mb4`
   - Collation: `utf8mb4_unicode_ci`

4. **Editar `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartly
DB_USERNAME=root
DB_PASSWORD=
```

## Passo 5: Executar Migrations

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan migrate
```

## Passo 6: Executar Seeders

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan db:seed
```

## Passo 7: Iniciar Servidor

**Opção A: Usar o Laragon (Recomendado)**

1. Abrir Laragon
2. Clicar em "Start All"
3. O projeto estará disponível em: `http://smartly.test`

**Opção B: Usar artisan serve**

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan serve
```

API disponível em: `http://localhost:8000/api`

## Passo 8: Instalar Dependências Node

```powershell
npm install
```

## Passo 9: Testar Instalação

### Testar API

Abrir navegador: `http://smartly.test/api/planos`

Ou se usar artisan serve: `http://localhost:8000/api/planos`

Deve retornar JSON com 3 planos.

### Testar Cadastro

Use o Postman ou curl:

```powershell
curl -X POST http://smartly.test/api/autenticacao/cadastro -H "Content-Type: application/json" -d "{\"nome\":\"Teste\",\"email\":\"teste@email.com\",\"password\":\"senha123\",\"password_confirmation\":\"senha123\",\"empresa_nome\":\"Empresa Teste\"}"
```

## Comandos Úteis

### Criar atalho para PHP e Artisan

Criar arquivo `artisan.bat` na raiz:

```batch
@echo off
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan %*
```

Agora pode usar: `artisan migrate`, `artisan db:seed`, etc.

### Limpar Cache

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan config:clear
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan cache:clear
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan route:clear
```

## Troubleshooting

### Erro: "No application encryption key has been specified"

```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan key:generate
```

### Erro: "Access denied for user 'root'@'localhost'"

Verificar senha do MySQL no `.env`. No Laragon padrão, a senha é vazia.

### Erro: "Could not find driver"

Verificar se extensão `pdo_mysql` está habilitada no `php.ini` do Laragon:

```ini
extension=pdo_mysql
```

### Permissões de Escrita

```powershell
icacls "C:\laragon\www\smartly\storage" /grant Everyone:(OI)(CI)F /T
icacls "C:\laragon\www\smartly\bootstrap\cache" /grant Everyone:(OI)(CI)F /T
```

## Próximos Passos

1. ✅ Backend funcionando
2. ✅ Testar rotas da API
3. ✅ Testar Electron: `npm run electron:dev`
4. ✅ Instalar extensão Chrome manualmente
