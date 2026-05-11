# 🔨 Build da Extensão SmartlyText

## Scripts Disponíveis

### 1️⃣ Build para Desenvolvimento
```powershell
.\build-extensao-dev.ps1
```
- **API URL**: `https://smartly.local:8000/api`
- **Arquivo gerado**: `public/downloads/extensao-smartly.zip`
- **Uso**: Testes locais com Laragon

### 2️⃣ Build para Produção
```powershell
.\build-extensao-prod.ps1
```
- **API URL**: `https://smartly.integreai.com.br/api`
- **Arquivo gerado**: `public/downloads/extensao-smartly-prod.zip`
- **Uso**: Distribuição para clientes

## Como Funciona

Os scripts criam automaticamente o arquivo `extensao/config.js` com a URL da API apropriada:

```javascript
// config.js gerado automaticamente
const CONFIG = {
    API_BASE_URL: 'https://smartly.integreai.com.br/api',
    AMBIENTE: 'producao'
};
```

## Arquivos Modificados

Os seguintes arquivos foram alterados para usar a configuração dinâmica:

- `extensao/popup.js` - usa `CONFIG.API_BASE_URL`
- `extensao/cliente-api.js` - usa `CONFIG.API_BASE_URL`
- `extensao/popup.html` - carrega `config.js`

## Fluxo de Trabalho

### Durante Desenvolvimento
1. Execute `.\build-extensao-dev.ps1`
2. Carregue `extensao-smartly.zip` no Chrome
3. Teste localmente

### Para Produção
1. Execute `.\build-extensao-prod.ps1`
2. Distribua `extensao-smartly-prod.zip` para clientes
3. Ou faça upload no servidor para download

## Atualização no Site

A seção de download em `resources/views/welcome.blade.php` aponta para:
```
{{ asset('downloads/extensao-smartly-prod.zip') }}
```

## ⚠️ Importante

- **Sempre** gere a versão de produção antes de distribuir
- **Nunca** distribua a versão de desenvolvimento para clientes
- O arquivo `config.js` é **gerado automaticamente** - não edite manualmente
- Após gerar, verifique se o arquivo ZIP foi criado corretamente

## Verificar Ambiente da Extensão

Para verificar qual ambiente está configurado:
1. Extraia o ZIP
2. Abra o arquivo `config.js`
3. Verifique o valor de `API_BASE_URL` e `AMBIENTE`
