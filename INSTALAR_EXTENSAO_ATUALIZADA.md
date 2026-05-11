# 🔧 Instalar Extensão Chrome Atualizada

## Passo a Passo

### 1. Recarregar a Extensão

Se a extensão já está instalada:

1. Abra `chrome://extensions/`
2. Encontre "Smartly - Respostas Rápidas"
3. Clique no botão **🔄 Recarregar**

### 2. Instalar Pela Primeira Vez

Se ainda não instalou:

1. Abra `chrome://extensions/`
2. Ative o **Modo do desenvolvedor** (canto superior direito)
3. Clique em **Carregar sem compactação**
4. Selecione a pasta: `C:\laragon\www\smartly\extensao`
5. Clique em **Selecionar pasta**

### 3. Configurar Token

1. **No Electron:**
   - Faça login
   - Clique no botão **"📋 Token"** (verde)
   - O token será copiado automaticamente

2. **Na Extensão:**
   - Clique no ícone da extensão no Chrome
   - Cole o token no campo
   - Clique em **"Salvar Token"**
   - Deve aparecer: "✅ Conectado como [seu nome]"

3. **Sincronizar Dados:**
   - Clique em **"🔄 Sincronizar Dados"**
   - Aguarde a mensagem "✅ Sincronizado!"

## Alterações Feitas

### popup.html
- ✅ Campo para colar token manualmente
- ✅ Instruções claras
- ✅ Interface melhorada

### popup.js
- ✅ Função para salvar token
- ✅ Sincronização de respostas
- ✅ Validação de token
- ✅ Feedback visual

### cliente-api.js
- ✅ URL correta: `https://smartly.local:8000/api`

## Como Usar

1. **Fazer login no Electron**
2. **Copiar token** (botão 📋)
3. **Configurar na extensão**
4. **Sincronizar dados**
5. **Usar no webmail** (digite `/` + atalho)

## Solução de Problemas

### Token não aceito
- Verificar se fez login no Electron
- Copiar token novamente
- Limpar dados da extensão e tentar novamente

### Erro ao sincronizar
- Verificar se Laravel está rodando
- Verificar URL da API
- Abrir console da extensão (F12) e ver erros

### Respostas não aparecem
- Criar respostas no Electron primeiro
- Sincronizar dados na extensão
- Verificar se tem atalho começando com `/`

## Console de Debug

Para ver logs da extensão:

1. Clique com botão direito no ícone da extensão
2. Selecione "Inspecionar popup"
3. Veja o console para erros

Ou:

1. Vá em `chrome://extensions/`
2. Clique em "Inspecionar visualizações service worker"
