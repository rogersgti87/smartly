# 📦 Como Instalar a Extensão Chrome

## 🚀 Instalação Passo a Passo

### 1. Abrir Gerenciador de Extensões

No Chrome ou Edge, acesse:
```
chrome://extensions/
```

Ou:
```
edge://extensions/
```

### 2. Ativar Modo Desenvolvedor

No canto superior direito, **ative** o botão:
```
⚙️ Modo do desenvolvedor
```

### 3. Carregar Extensão

Clique em:
```
📁 Carregar sem compactação
```

### 4. Selecionar Pasta

Navegue até:
```
C:\laragon\www\smartly\extensao
```

E clique em **"Selecionar pasta"**

### 5. Extensão Instalada! ✅

Você verá o card da extensão:
```
Smartly - Respostas Rápidas
Versão 1.0.0
```

### 6. Fixar na Barra (Opcional)

1. Clicar no ícone de **🧩 extensões** (ao lado da barra de endereço)
2. Encontrar "Smartly - Respostas Rápidas"
3. Clicar no **📌 pin** para fixar

## 🧪 Testar a Extensão

### Teste 1: Abrir Popup

1. Clicar no ícone da extensão
2. Deve abrir popup com status

### Teste 2: Gmail

1. Abrir https://mail.google.com/
2. Compor novo e-mail
3. No campo de texto, você deve ver:
   - Botão flutuante "📝 Respostas" (canto inferior direito)

### Teste 3: Painel Lateral

1. No Gmail, clicar no botão "Respostas"
2. Painel lateral deve abrir pela direita
3. Campo de busca deve aparecer

### Teste 4: Atalho de Teclado

1. No campo de e-mail, digitar: `/teste`
2. Pressionar **TAB**
3. Se houver template com atalho `/teste`, será inserido

## ❌ Troubleshooting

### Erro: "Could not load manifest"

**Causa:** Arquivos faltando ou manifest.json inválido

**Solução:**
1. Verificar se todos os arquivos estão na pasta
2. O erro de ícones já foi corrigido no manifest

### Erro: "Refused to execute inline script"

**Causa:** Política de segurança do navegador

**Solução:** Já está correto no manifest V3

### Extensão não aparece no site

**Causa:** Permissões ou URL não permitida

**Solução:**
1. Verificar permissões no manifest
2. Recarregar extensão
3. Recarregar página do Gmail

### Botão não aparece

**Causa:** Content script não carregou

**Solução:**
1. Abrir DevTools (F12)
2. Ver Console para erros
3. Verificar se arquivo `content.js` existe
4. Recarregar página

## 📝 Arquivos da Extensão

Certifique-se que existem:

```
extensao/
├── manifest.json          ✅
├── background.js          ✅
├── content.js             ✅
├── content.css            ✅
├── popup.html             ✅
├── popup.js               ✅
├── cliente-api.js         ✅
├── substituidor-variaveis.js ✅
├── provedor-webmail.js    ✅
├── gerenciador-respostas.js ✅
├── icon-16.png            ⚪ (opcional)
├── icon-48.png            ⚪ (opcional)
└── icon-128.png           ⚪ (opcional)
```

## 🔄 Recarregar Extensão

Após fazer alterações:

1. Ir em `chrome://extensions/`
2. Encontrar "Smartly"
3. Clicar no ícone **⟳ Reload**

## 🎯 Próximos Passos

1. ✅ Instalar extensão
2. ✅ Testar no Gmail
3. ✅ Configurar API (se necessário)
4. ✅ Criar templates no backend
5. ✅ Usar atalhos no webmail

## 📚 Documentação

- Manifest V3: https://developer.chrome.com/docs/extensions/mv3/
- Content Scripts: https://developer.chrome.com/docs/extensions/mv3/content_scripts/
- Chrome Storage: https://developer.chrome.com/docs/extensions/reference/storage/

## ✅ Status

🟢 **Extensão pronta para usar!** (funciona sem ícones)

Para adicionar ícones, veja: `CRIAR_ICONES_EXTENSAO.md`
