# 🐛 Debug da Extensão Chrome

## Como Verificar se Está Funcionando

### 1. Recarregar a Extensão
1. Abra `chrome://extensions/`
2. Encontre **"Smartly"**
3. Clique **🔄 Recarregar**

### 2. Abrir Console de Debug no Gmail

1. Abra `https://mail.google.com`
2. Pressione **`F12`** para abrir DevTools
3. Vá para aba **"Console"**

### 3. Verificar Mensagens de Inicialização

Deve aparecer:
```
🚀 Smartly Content Script carregado v2.0
🚀 Inicializando Smartly...
📦 Dados do storage: {token: "...", respostas: Array(X)}
✅ X respostas carregadas: [...]
✅ Smartly inicializado!
💡 Respostas disponíveis: X
📖 Use Ctrl+Espaço ou /atalho+Tab
```

### 4. Testar Ctrl+Espaço

1. Clique em **"Escrever"** no Gmail
2. Clique no corpo do e-mail
3. Pressione **`Ctrl + Espaço`**

**Console deve mostrar:**
```
⌨️ Tecla pressionada: {key: " ", code: "Space", ctrl: true, ...}
🎯 Ctrl+Espaço detectado!
✅ Editor encontrado: [seletor]
📋 Criando menu dropdown em X Y
✅ Menu dropdown criado com X itens
```

### 5. Testar /atalho + Tab

1. No corpo do e-mail, digite: `/teste`
2. Pressione **`Tab`**

**Console deve mostrar:**
```
⌨️ Tab pressionado
🔍 Texto antes do Tab: /teste
✅ Atalho encontrado: [nome da resposta]
✅ Resposta inserida via Tab
```

## Problemas Comuns

### ❌ "Nenhuma resposta disponível"

**Causa:** Dados não sincronizados

**Solução:**
1. Clique no ícone da extensão
2. Verifique se o token está configurado
3. Clique em **"🔄 Sincronizar Dados"**
4. Aguarde "✅ Sincronizado!"
5. Recarregue o Gmail (F5)

### ❌ "Token não encontrado"

**Console mostra:** `⚠️ Token não encontrado`

**Solução:**
1. No Electron, faça login
2. Clique no botão **"📋 Token"**
3. Na extensão, cole o token
4. Clique em **"Salvar Token"**
5. Clique em **"🔄 Sincronizar Dados"**

### ❌ "Editor não encontrado"

**Console mostra:** `⚠️ Editor não encontrado`

**Solução:**
1. Clique em **"Escrever"** no Gmail
2. Aguarde a janela abrir completamente
3. **Clique dentro do corpo do e-mail**
4. Tente Ctrl+Espaço novamente

### ❌ Ctrl+Espaço não funciona

**Console NÃO mostra:** `🎯 Ctrl+Espaço detectado!`

**Possíveis causas:**
1. Outra extensão está capturando o atalho
2. Gmail não está com foco
3. Listener não foi adicionado

**Solução:**
1. Desative temporariamente outras extensões
2. Clique no corpo do e-mail
3. Recarregue a extensão
4. Recarregue o Gmail (F5)

### ❌ /atalho + Tab não funciona

**Console mostra:** `❌ Atalho não encontrado: /teste`

**Causa:** Atalho não existe ou nome diferente

**Solução:**
1. Verifique os atalhos disponíveis no Electron
2. Sincronize novamente os dados
3. No console, digite: `console.log(respostasCache)`
4. Veja quais atalhos estão disponíveis

## Comandos de Debug no Console

### Ver respostas carregadas:
```javascript
chrome.storage.local.get(['respostas'], (data) => {
    console.log('Respostas:', data.respostas);
});
```

### Ver token:
```javascript
chrome.storage.local.get(['token'], (data) => {
    console.log('Token:', data.token ? 'Configurado' : 'Não configurado');
});
```

### Limpar todos os dados:
```javascript
chrome.storage.local.clear(() => {
    console.log('Storage limpo');
});
```

### Forçar recarregar respostas:
```javascript
location.reload();
```

## Verificar Seletores do Editor

No console do Gmail:
```javascript
// Gmail novo
document.querySelector('div[contenteditable="true"][role="textbox"]')

// Gmail antigo  
document.querySelector('div.Am.Al.editable')

// Genérico
document.querySelector('[contenteditable="true"]')
```

Se algum retornar o elemento, o editor foi encontrado.

## Estado Esperado

✅ **Tudo Funcionando:**
```
Console:
  🚀 Smartly inicializado
  ✅ X respostas carregadas
  
Comportamento:
  - Ctrl+Espaço → Menu abre
  - /atalho + Tab → Resposta inserida
  - Console sem erros em vermelho
```

## Logs Completos de Sucesso

```
🚀 Smartly Content Script carregado v2.0
🚀 Inicializando Smartly...
📦 Dados do storage: {token: "abc...", respostas: Array(3)}
✅ 3 respostas carregadas: [{titulo: "Saudação", atalho: "/oi", ...}, ...]
✅ Smartly inicializado!
💡 Respostas disponíveis: 3
📖 Use Ctrl+Espaço ou /atalho+Tab

[Usuário pressiona Ctrl+Espaço]
⌨️ Tecla pressionada: {key: " ", code: "Space", ctrl: true}
🎯 Ctrl+Espaço detectado!
✅ Editor encontrado: div[contenteditable="true"][role="textbox"]
📋 Criando menu dropdown em 150 200
✅ Menu dropdown criado com 3 itens

[Usuário clica em resposta]
🖱️ Clicou em: Saudação
📝 Inserindo resposta: Saudação
✅ Editor encontrado: div[contenteditable="true"][role="textbox"]
✅ Resposta inserida com sucesso!
🗑️ Menu dropdown fechado
```

## Ainda Não Funciona?

Me envie os seguintes dados:

1. **Print do console** (F12) após abrir Gmail
2. **Todas as mensagens em vermelho** (erros)
3. **Resultado deste comando:**
   ```javascript
   chrome.storage.local.get(null, (data) => console.log(data))
   ```
4. **URL exata** que está usando (ex: mail.google.com/mail/u/0/...)
