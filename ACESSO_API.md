# 🔧 Como Acessar a API - Guia de Troubleshooting

## ❌ Erro 404 - Causas Comuns

### 1. URL Incorreta

❌ **Errado:**
```
https://smartly.local:8000/api
```

✅ **Correto - Usando Laragon (Recomendado):**
```
http://smartly.test/api
```

✅ **Correto - Usando artisan serve:**
```
http://localhost:8000/api
```

## 🎯 URLs Corretas por Método

### Opção A: Usando Laragon (Recomendado)

**Pré-requisitos:**
1. Abrir Laragon
2. Clicar em "Start All"
3. O projeto automaticamente fica disponível em `smartly.test`

**URLs:**
- Homepage: `http://smartly.test`
- API Root: `http://smartly.test/api`
- Listar Planos: `http://smartly.test/api/planos`
- Login: `http://smartly.test/api/autenticacao/login`

**Características:**
- ✅ Não precisa de porta
- ✅ HTTPS automático (certificado SSL)
- ✅ Múltiplos projetos simultâneos
- ✅ MySQL já configurado

### Opção B: Usando artisan serve

**Como iniciar:**

**PowerShell/CMD:**
```cmd
cd C:\laragon\www\smartly
artisan.bat serve
```

**Ou com PHP completo:**
```cmd
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan serve
```

**URLs:**
- Homepage: `http://localhost:8000`
- API Root: `http://localhost:8000/api`
- Listar Planos: `http://localhost:8000/api/planos`
- Login: `http://localhost:8000/api/autenticacao/login`

**Características:**
- ✅ HTTP (não HTTPS)
- ✅ Porta 8000
- ✅ Localhost
- ❌ Apenas um projeto por vez

## 🧪 Testes Rápidos

### 1. Testar API Root (Deve funcionar sem autenticação)

**Navegador:**
```
http://smartly.test/api
```
ou
```
http://localhost:8000/api
```

**Resposta esperada:**
```json
{
  "app": "Smartly - Respostas Rápidas",
  "version": "1.0.0",
  "status": "online",
  "endpoints": {
    "GET /api/planos": "Listar planos (requer autenticação)",
    "POST /api/autenticacao/login": "Fazer login",
    "POST /api/autenticacao/cadastro": "Cadastrar usuário"
  }
}
```

### 2. Testar Listagem de Planos (Agora público)

**Navegador:**
```
http://smartly.test/api/planos
```

**Resposta esperada:**
```json
{
  "planos": [
    {
      "id": 1,
      "nome": "Básico",
      "valor": "19.90",
      ...
    }
  ]
}
```

### 3. Testar Cadastro

**cURL (PowerShell):**
```powershell
curl -X POST http://smartly.test/api/autenticacao/cadastro `
  -H "Content-Type: application/json" `
  -d '{\"nome\":\"Teste\",\"email\":\"teste@email.com\",\"password\":\"senha123\",\"password_confirmation\":\"senha123\",\"empresa_nome\":\"Empresa Teste\"}'
```

**Postman/Insomnia:**
```
POST http://smartly.test/api/autenticacao/cadastro
Content-Type: application/json

{
  "nome": "João Silva",
  "email": "joao@email.com",
  "password": "senha123",
  "password_confirmation": "senha123",
  "empresa_nome": "Minha Empresa"
}
```

## 🔍 Diagnóstico de Problemas

### Problema: "Não consigo acessar smartly.test"

**Solução:**
1. Abrir Laragon
2. Clicar em "Start All"
3. Aguardar MySQL e Apache iniciarem (ícones ficam verdes)
4. Testar: `http://smartly.test`

Se não funcionar:
1. Menu Laragon > Preferences > General
2. Verificar se "Auto virtual hosts" está marcado
3. Clicar em "Menu > Apache > Reload"

### Problema: "Página em branco ou erro 500"

**Causa:** Laravel não configurado

**Solução:**
```cmd
cd C:\laragon\www\smartly

# Gerar chave se não tiver
artisan.bat key:generate

# Limpar cache
artisan.bat config:clear
artisan.bat route:clear
artisan.bat cache:clear

# Executar migrations se não executou
artisan.bat migrate
artisan.bat db:seed
```

### Problema: "localhost:8000 não funciona"

**Causa:** Servidor não está rodando

**Solução:**
```cmd
cd C:\laragon\www\smartly
artisan.bat serve
```

Deixe o terminal aberto enquanto usa a aplicação.

### Problema: "Erro 404 em /api/planos"

**Causa:** Banco de dados não configurado ou seeders não executados

**Solução:**
```cmd
# 1. Verificar .env
type .env

# 2. Criar banco de dados 'smartly' no HeidiSQL (Laragon)

# 3. Executar migrations
artisan.bat migrate

# 4. Executar seeders (cria os 3 planos)
artisan.bat db:seed

# 5. Limpar cache
artisan.bat config:clear
```

### Problema: "HTTPS não funciona"

**No artisan serve:** Não tem HTTPS, use HTTP
- ❌ `https://localhost:8000`
- ✅ `http://localhost:8000`

**No Laragon:** HTTPS automático
- ✅ `https://smartly.test`
- ✅ `http://smartly.test` (redireciona para HTTPS)

## 📱 Testando com Postman/Insomnia

### Importar Collection

Endpoints disponíveis:

**Públicos (sem autenticação):**
- `GET /api` - Info da API
- `GET /api/planos` - Listar planos
- `POST /api/autenticacao/login` - Login
- `POST /api/autenticacao/cadastro` - Cadastro

**Protegidos (requer token):**
- `GET /api/eu` - Dados do usuário logado
- `GET /api/assinatura` - Assinatura atual
- `POST /api/assinatura/checkout-pix` - Criar cobrança PIX
- CRUD `/api/respostas-rapidas`
- CRUD `/api/assinaturas-email`

### Como Usar Token

1. **Fazer login ou cadastro**
2. **Copiar o token da resposta**
3. **Adicionar header em todas requisições:**
   ```
   Authorization: Bearer SEU_TOKEN_AQUI
   ```

## ✅ Checklist Final

- [ ] Laragon está rodando (Start All)
- [ ] Banco de dados `smartly` criado
- [ ] Arquivo `.env` configurado
- [ ] `artisan.bat migrate` executado
- [ ] `artisan.bat db:seed` executado
- [ ] Teste: `http://smartly.test/api` retorna JSON
- [ ] Teste: `http://smartly.test/api/planos` retorna 3 planos

## 🎯 URLs Finais

**Use estas URLs:**
- 🟢 `http://smartly.test/api` (Laragon)
- 🟢 `http://localhost:8000/api` (artisan serve)

**NÃO use:**
- ❌ `https://smartly.local:8000/api`
- ❌ `http://smartly.local/api`
- ❌ Qualquer coisa com `.local` ou porta 8000 com HTTPS
