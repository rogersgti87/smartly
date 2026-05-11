# ✅ Checklist - Antes de Instalar a Extensão

## 📋 Arquivos Necessários

Verifique se TODOS estes arquivos existem na pasta `extensao/`:

- ✅ `manifest.json` - Configuração principal
- ✅ `background.js` - Service worker
- ✅ `content.js` - Script injetado nas páginas
- ✅ `content.css` - Estilos do botão e painel
- ✅ `popup.html` - Interface do popup
- ✅ `popup.js` - Lógica do popup
- ✅ `cliente-api.js` - Comunicação com API
- ✅ `substituidor-variaveis.js` - Substituição de variáveis
- ✅ `provedor-webmail.js` - Detecção de webmail
- ✅ `gerenciador-respostas.js` - Gerenciamento de templates

## ⚠️ NÃO são necessários:

- ⚪ Ícones (extensão funciona sem eles)
- ⚪ Assets extras

## 🚀 Instalar Extensão - Passo a Passo

### 1. Abrir Chrome
```
chrome://extensions/
```

### 2. Ativar Modo Desenvolvedor
No canto superior direito, ativar o **toggle**.

### 3. Carregar Extensão
1. Clicar em **"Carregar sem compactação"**
2. Navegar até: `C:\laragon\www\smartly\extensao`
3. Clicar **"Selecionar pasta"**

### 4. Pronto! ✅
Você deve ver:
```
✅ Smartly - Respostas Rápidas
   Versão 1.0.0
   ID: [gerado automaticamente]
```

## 🧪 Testar Funcionamento

### Teste 1: Popup
1. Clicar no ícone da extensão (barra de ferramentas)
2. Deve abrir popup com informações

### Teste 2: Gmail
1. Abrir: https://mail.google.com/
2. Clicar em "Escrever" (novo e-mail)
3. Procurar botão **"📝 Respostas"** no canto inferior direito

### Teste 3: Painel Lateral
1. Clicar no botão "Respostas"
2. Painel deve abrir pela direita
3. Ver campo de busca

## ❌ Erros Comuns

### "Could not load manifest"
**Causa:** Arquivo manifest.json inválido ou faltando

**Solução:** 
- Já foi corrigido! Manifest sem ícones agora.
- Tente novamente: carregar a pasta `extensao/`

### "Errors" (aba de erros na extensão)
**Causa:** Erros de JavaScript nos arquivos

**Solução:**
1. Clicar em "Errors" para ver detalhes
2. Se houver erro, me informe qual é

### Extensão instalada mas não funciona
**Causa:** Permissões ou scripts não carregados

**Solução:**
1. Recarregar extensão (ícone ⟳)
2. Recarregar página do Gmail (F5)
3. Abrir Console (F12) para ver erros

## 🔍 Debug

Se não funcionar, verificar:

1. **Console do navegador (F12)**
   - Ver se há erros em vermelho
   
2. **Aba Errors da extensão**
   - Ir em `chrome://extensions/`
   - Clicar em "Errors" na extensão

3. **Recarregar tudo**
   - Recarregar extensão (⟳)
   - Recarregar página do site (F5)

## ✅ Status Atual

🟢 **Manifest corrigido** - SEM referências de ícones
🟢 **Todos os arquivos criados** - 10 arquivos JS/HTML/CSS
🟢 **Pronto para instalar!**

## 📝 Próximos Passos

1. ✅ Instalar extensão no Chrome
2. ✅ Testar no Gmail
3. ✅ Configurar API do backend
4. ✅ Criar templates de respostas
5. ✅ Usar atalhos no webmail

**Tente instalar agora! Deve funcionar sem erros de ícones.** 🎯
