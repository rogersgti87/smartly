# 🚀 Testar Login e Gerenciar Respostas

## 1️⃣ Iniciar Laravel

### Opção A - Laragon (Recomendado):
```
Laragon → Start All
```
API estará em: `https://smartly.local:8000/api`

### Opção B - Artisan Serve:
```powershell
cd c:\laragon\www\smartly
artisan.bat serve
```
API estará em: `http://localhost:8000/api`

**Configuração Atual do Electron**: `https://smartly.local:8000/api`

## 2️⃣ Configurar Banco de Dados (EXECUTADO ✅)

Banco já configurado com:
- ✅ Migrations aplicadas
- ✅ Planos cadastrados
- ✅ Usuários de teste criados
- ✅ Empresas e assinaturas ativas

Se precisar recriar:
```powershell
.\artisan.bat migrate:fresh --seed
```

## 3️⃣ Usuários de Teste Já Criados ✅

Já foram criados dois usuários de teste com empresa e assinatura ativa:

- **Email**: teste@teste.com | **Senha**: 123456
- **Email**: teste2@teste.com | **Senha**: 123456

(Se quiser recriar, execute: `.\artisan.bat db:seed --class=UsuarioTesteSeeder`)

## 4️⃣ Testar Electron

```powershell
npm run electron:dev
```

### Login:
- **Email**: teste@teste.com
- **Senha**: 123456

### Funcionalidades:
- ✅ Login
- ✅ Listar respostas rápidas
- ✅ Criar nova resposta
- ✅ Editar resposta
- ✅ Sair

## 5️⃣ Problemas Comuns

### Erro de conexão:
- Verificar se Laravel está rodando
- Verificar URL no arquivo `electron/comunicacao-api.js` (linha 4)
- Padrão: `http://localhost:8000/api`

### Login não funciona:
- Verificar se usuário foi criado no banco
- Verificar se `password` está sendo enviado (não `senha`)

### Respostas não carregam:
- Verificar autenticação (token salvo)
- Verificar middlewares da rota no Laravel

## 🎯 Checklist

- [ ] Laravel rodando
- [ ] Banco configurado
- [ ] Migrations rodadas
- [ ] Planos populados
- [ ] Usuário criado
- [ ] Electron iniciado
- [ ] Login funcionando
- [ ] CRUD de respostas funcionando
