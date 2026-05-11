# ⚙️ Configurar URL da API

## URL Atual
O Electron está configurado para usar: `https://smartly.local:8000/api`

## Alterar URL da API

### Opção 1: Variável de Ambiente (Recomendado)
Crie o arquivo `.env.electron` na raiz:

```env
API_BASE_URL=https://smartly.local:8000/api
```

### Opção 2: Editar Código Diretamente
Edite `electron/comunicacao-api.js` linha 5:

```javascript
const API_BASE_URL = process.env.API_BASE_URL || 'SUA_URL_AQUI';
```

## URLs Disponíveis

### Laragon Virtual Host
- `http://smartly.test/api` (sem porta)
- `https://smartly.test/api` (com SSL)

### Laragon com Porta
- `https://smartly.local:8000/api`

### Artisan Serve
- `http://localhost:8000/api`

## Certificado SSL Autoassinado

O Electron está configurado para aceitar certificados SSL autoassinados em desenvolvimento.

Se tiver problemas de conexão, verifique:
1. Firewall do Windows
2. Laravel está rodando
3. URL está acessível no navegador
