# ⌨️ Atalhos da Extensão Smartly

## Como Usar as Respostas Rápidas no Gmail

### 🎯 3 Formas de Inserir Respostas

## 1️⃣ Menu Dropdown (Ctrl+Espaço) - RECOMENDADO

**Como funcionar:**
1. Abra Gmail e clique em "Escrever"
2. Posicione o cursor no corpo do e-mail
3. Pressione: **`Ctrl + Espaço`**
4. Menu flutuante aparece na posição do cursor
5. Use `↑` `↓` para navegar
6. Pressione `Enter` para inserir
7. Ou clique com mouse na resposta desejada

**Atalhos de teclado no menu:**
- **`Ctrl + Espaço`** - Abrir menu
- **`↑` / `↓`** - Navegar nas respostas
- **`Enter`** - Selecionar resposta destacada
- **`Esc`** - Fechar menu

## 2️⃣ Atalho Direto (Tab)

**Como funciona:**
1. Digite `/` seguido do atalho
2. Exemplo: `/oi`
3. Pressione **`Tab`**
4. O texto `/oi` é substituído pela resposta completa

**Exemplo:**
```
Digite: /boleto [Tab]
Resultado: "Segue em anexo o boleto solicitado..."
```

## 3️⃣ Painel Lateral (Botão)

**Como funciona:**
1. Clique no botão **"📝 Respostas"** (canto inferior direito)
2. Painel lateral abre
3. Navegue pela lista ou use busca
4. Clique na resposta para inserir

**Campo de busca:**
- Filtra respostas por título, atalho ou conteúdo
- Digite enquanto o painel está aberto

## 📋 Resumo dos Atalhos

| Ação | Atalho |
|------|--------|
| Abrir menu dropdown | `Ctrl + Espaço` |
| Navegar para cima | `↑` |
| Navegar para baixo | `↓` |
| Selecionar resposta | `Enter` |
| Fechar menu | `Esc` |
| Inserir via atalho | `/atalho + Tab` |

## 💡 Dicas de Uso

### Menu Dropdown (Mais Rápido)
1. `Ctrl + Espaço` → Menu abre
2. `↓ ↓ ↓` → Navega até resposta
3. `Enter` → Insere

**Total: 3 teclas** ⚡

### Atalho Direto (Mais Eficiente para Frequentes)
1. `/oi` → Digita atalho
2. `Tab` → Insere

**Total: 4 teclas** ⚡⚡

### Painel Lateral (Melhor para Navegar)
- Use quando não lembra o atalho
- Bom para ver todas as opções
- Campo de busca útil

## 🎨 Visual do Menu Dropdown

```
┌─────────────────────────────┐
│ Saudação                    │
│ /oi                         │ ← Item selecionado (azul)
├─────────────────────────────┤
│ Informações Boleto          │
│ /boleto                     │
├─────────────────────────────┤
│ Prazo de Entrega            │
│ /prazo                      │
└─────────────────────────────┘
```

## 🔧 Configuração Inicial

### Antes de usar:

1. ✅ Criar respostas no Electron
2. ✅ Copiar token para extensão
3. ✅ Sincronizar dados na extensão
4. ✅ Recarregar página do Gmail

### Verificar se está funcionando:

1. Abra o console (F12)
2. Deve ver:
   ```
   🚀 Smartly Content Script carregado
   ✅ X respostas carregadas do storage
   ✅ Smartly inicializado!
   ```

## ❓ Solução de Problemas

### Menu não abre com Ctrl+Espaço
- ✅ Clique dentro do corpo do e-mail primeiro
- ✅ Verifique se tem respostas sincronizadas
- ✅ Recarregue a página (F5)

### Tab não substitui atalho
- ✅ Certifique-se de digitar `/` antes
- ✅ Exemplo correto: `/oi` + Tab
- ✅ O atalho deve existir nas respostas

### Resposta não insere
- ✅ Verifique se está no corpo do e-mail
- ✅ Não no campo "Para:" ou "Assunto"
- ✅ Abra uma janela de "Escrever" no Gmail

## 📖 Fluxo Ideal de Trabalho

### Resposta Frequente (Use atalho direto):
```
/oi [Tab] → Insere saudação
```

### Resposta Ocasional (Use menu):
```
Ctrl+Espaço → ↓ ↓ Enter → Insere
```

### Explorando Respostas (Use painel):
```
Clique botão → Navega lista → Clique resposta
```

## 🎯 Exemplo Completo

**Situação:** Responder e-mail com saudação e prazo

```
1. Clique em "Responder" no Gmail
2. Ctrl+Espaço → Menu abre
3. ↓ (navega até "Saudação")
4. Enter → Insere "Olá, tudo bem?"
5. [Enter] [Enter] (pula linhas)
6. /prazo [Tab] → Insere informação de prazo
7. [Enter] [Enter]
8. /agradecimento [Tab] → Insere despedida
9. Enviar!
```

**Resultado:** E-mail completo em segundos! ⚡
