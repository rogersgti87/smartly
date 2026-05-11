# 🧪 Testar Extensão Chrome - Gerenciamento de Respostas

## Pré-requisitos

1. **Laravel rodando**
   ```powershell
   cd C:\laragon\www\smartly
   php artisan serve
   # Ou use Laragon: Start All
   ```

2. **Extensão instalada**
   - `chrome://extensions/`
   - Modo desenvolvedor ativado
   - Extensão carregada da pasta `extensao/`

3. **Banco de dados populado**
   ```powershell
   php artisan migrate:fresh --seed
   ```

## 🎯 Testes Básicos

### 1. Login na Extensão

1. **Abrir extensão**
   - Clique no ícone da extensão na barra do Chrome

2. **Fazer login**
   - Email: `teste@teste.com`
   - Senha: `123456`
   - Clique "Entrar"

3. **Verificar:**
   - ✅ Status muda para "✅ Conectado"
   - ✅ Aparece nome do usuário e empresa
   - ✅ Botões "📝 Gerenciar", "🔄 Sincronizar" e "Sair" visíveis
   - ✅ Alerta de sucesso aparece

**Esperado**: Login bem-sucedido, respostas sincronizadas automaticamente.

---

### 2. Ver Lista de Respostas

1. **Clicar em "📝 Gerenciar"**

2. **Verificar:**
   - ✅ Lista de respostas aparece
   - ✅ Cada resposta mostra:
     - Título
     - Atalho (badge azul)
     - Badges (HTML se marcado, Ativo/Inativo)
     - Preview do conteúdo
     - Botões "✏️ Editar" e "🗑️ Excluir"

**Esperado**: Lista todas as respostas cadastradas no banco.

---

### 3. Criar Nova Resposta (Texto Simples)

1. **Clicar em "+ Nova"**

2. **Preencher formulário:**
   - **Título**: `Teste - Resposta Simples`
   - **Atalho**: `/teste`
   - **Conteúdo**:
     ```
     Olá!
     
     Esta é uma resposta de teste.
     
     Obrigado!
     ```
   - **Esta resposta contém HTML**: ❌ Desmarcado
   - **Ativa**: ✅ Marcado

3. **Clicar em "Salvar"**

4. **Verificar:**
   - ✅ Alerta de sucesso
   - ✅ Volta para lista de respostas
   - ✅ Nova resposta aparece na lista
   - ✅ Badge "Ativo" visível
   - ✅ SEM badge "HTML"

**Esperado**: Resposta criada com sucesso e salva no banco.

---

### 4. Criar Nova Resposta (HTML)

1. **Clicar em "+ Nova"**

2. **Preencher formulário:**
   - **Título**: `Teste - Resposta HTML`
   - **Atalho**: `/testehtml`
   - **Esta resposta contém HTML**: ✅ Marcar
   - **Conteúdo HTML**:
     ```html
     <p>Olá!</p>
     <p>Esta é uma resposta com <strong>HTML</strong>.</p>
     <ul>
       <li>Item 1</li>
       <li>Item 2</li>
       <li>Item 3</li>
     </ul>
     <p><em>Obrigado!</em></p>
     ```
   - **Ativa**: ✅ Marcado

3. **Verificar antes de salvar:**
   - ✅ Label mudou para "Conteúdo HTML:"
   - ✅ Help text mudou para instruções HTML

4. **Clicar em "Salvar"**

5. **Verificar:**
   - ✅ Alerta de sucesso
   - ✅ Nova resposta aparece na lista
   - ✅ Badge "HTML" visível
   - ✅ Badge "Ativo" visível

**Esperado**: Resposta HTML criada com sucesso.

---

### 5. Editar Resposta

1. **Na lista, clicar "✏️ Editar"** em uma resposta

2. **Verificar:**
   - ✅ Título do formulário: "Editar Resposta"
   - ✅ Campos preenchidos com dados atuais
   - ✅ Checkbox HTML reflete estado atual

3. **Modificar:**
   - Mudar título para: `[EDITADO] ${titulo_original}`
   - Adicionar texto no conteúdo

4. **Clicar em "Salvar"**

5. **Verificar:**
   - ✅ Alerta de sucesso "atualizada"
   - ✅ Lista atualizada com novo título
   - ✅ Mudanças visíveis na lista

**Esperado**: Resposta editada com sucesso.

---

### 6. Desativar Resposta

1. **Editar uma resposta**

2. **Desmarcar checkbox "Ativa"**

3. **Salvar**

4. **Verificar:**
   - ✅ Badge muda de "Ativo" para "Inativo"
   - ✅ Badge "Inativo" tem cor cinza

**Esperado**: Resposta desativada (não aparecerá no menu Ctrl+Espaço).

---

### 7. Excluir Resposta

1. **Na lista, clicar "🗑️ Excluir"** em uma resposta

2. **Confirmar exclusão** no popup

3. **Verificar:**
   - ✅ Alerta de sucesso "excluída"
   - ✅ Resposta removida da lista
   - ✅ Lista atualizada

**Esperado**: Resposta excluída permanentemente.

---

### 8. Testar Resposta no Gmail (Texto)

1. **Abrir Gmail**: https://mail.google.com

2. **Clicar em "Escrever"**

3. **No corpo do email:**
   - Pressionar `Ctrl + Espaço`

4. **Verificar:**
   - ✅ Menu dropdown aparece no cursor
   - ✅ Respostas ATIVAS estão listadas
   - ✅ Respostas INATIVAS não aparecem

5. **Clicar em uma resposta de texto**

6. **Verificar:**
   - ✅ Texto inserido corretamente
   - ✅ Quebras de linha preservadas
   - ✅ Menu fecha automaticamente

**Esperado**: Resposta de texto inserida corretamente.

---

### 9. Testar Resposta no Gmail (HTML)

1. **No corpo do email:**
   - Pressionar `Ctrl + Espaço`

2. **Clicar em uma resposta HTML**

3. **Verificar:**
   - ✅ HTML renderizado (negrito, listas, etc.)
   - ✅ Não mostra tags HTML como texto
   - ✅ Formatação aplicada corretamente
   - ✅ Listas com bullets aparecem
   - ✅ Links clicáveis (se houver)

**Esperado**: HTML renderizado e formatado corretamente.

---

### 10. Testar Atalho Direto (/atalho + Tab)

1. **No corpo do email:**
   - Digite: `/teste`
   - Pressione `Tab`

2. **Verificar:**
   - ✅ Texto `/teste` substituído pela resposta
   - ✅ Resposta inserida corretamente

**Esperado**: Atalho funciona e substitui o texto.

---

### 11. Sincronização Manual

1. **Abrir extensão**

2. **Clicar em "🔄 Sincronizar"**

3. **Verificar:**
   - ✅ Botão muda para "🔄 Sincronizando..."
   - ✅ Alerta de sucesso com quantidade de respostas
   - ✅ Botão volta para "🔄 Sincronizar"

**Esperado**: Sincronização manual funciona.

---

### 12. Logout

1. **Clicar em "Sair"**

2. **Confirmar no popup**

3. **Verificar:**
   - ✅ Status volta para "⚠️ Faça login"
   - ✅ Tela de login aparece
   - ✅ Token removido do storage
   - ✅ Respostas ainda estão em cache (opcional)

**Esperado**: Logout realizado com sucesso.

---

## 🐛 Testes de Erro

### 1. Login com Credenciais Inválidas

1. **Tentar login com:**
   - Email: `invalido@teste.com`
   - Senha: `senha_errada`

2. **Verificar:**
   - ✅ Alerta de erro
   - ✅ Não faz login
   - ✅ Botão volta ao normal

---

### 2. Criar Resposta com Campos Vazios

1. **Clicar "+ Nova"**

2. **Deixar campos vazios e clicar "Salvar"**

3. **Verificar:**
   - ✅ Validação HTML impede submit
   - ✅ Campos obrigatórios destacados

---

### 3. Laravel Offline

1. **Parar o Laravel** (`Ctrl+C` ou Stop Laragon)

2. **Tentar fazer login**

3. **Verificar:**
   - ✅ Alerta de erro de conexão
   - ✅ Mensagem: "Verifique se o Laravel está rodando"

---

### 4. Token Expirado

1. **Fazer login**

2. **Manualmente limpar token** (F12 → Console):
   ```javascript
   chrome.storage.local.set({ token: 'token_invalido' })
   ```

3. **Tentar sincronizar**

4. **Verificar:**
   - ✅ Alerta "Sessão expirada"
   - ✅ Volta para tela de login
   - ✅ Storage limpo

---

## ✅ Checklist Completo

- [ ] Login bem-sucedido
- [ ] Ver lista de respostas
- [ ] Criar resposta de texto
- [ ] Criar resposta HTML
- [ ] Editar resposta
- [ ] Desativar resposta
- [ ] Excluir resposta
- [ ] Inserir texto no Gmail (Ctrl+Espaço)
- [ ] Inserir HTML no Gmail (Ctrl+Espaço)
- [ ] Atalho direto funciona (/atalho + Tab)
- [ ] Sincronização manual funciona
- [ ] Logout funciona
- [ ] Erro de login tratado
- [ ] Validação de campos funciona
- [ ] Erro de conexão tratado
- [ ] Token expirado tratado

## 🔍 Debug

### Ver Logs da Extensão

1. **Popup:**
   - Clicar com botão direito na extensão
   - "Inspecionar elemento"
   - Aba "Console"

2. **Content Script:**
   - Abrir Gmail
   - Pressionar `F12`
   - Aba "Console"
   - Procurar por `🚀 Smartly Content Script`

### Ver Requisições à API

1. **Abrir DevTools** (F12)
2. **Aba "Network"**
3. **Filtrar por "Fetch/XHR"**
4. **Fazer ação na extensão**
5. **Ver requisições:**
   - Status code
   - Headers
   - Response

### Ver Dados no Storage

```javascript
// Abrir console (F12) na extensão
chrome.storage.local.get(null, (data) => {
    console.log('Storage completo:', data);
});

// Ver apenas token
chrome.storage.local.get(['token'], (data) => {
    console.log('Token:', data.token);
});

// Ver respostas
chrome.storage.local.get(['respostas'], (data) => {
    console.log('Respostas:', data.respostas);
});
```

### Ver Logs do Laravel

```powershell
# Ver logs em tempo real
Get-Content storage\logs\laravel.log -Tail 50 -Wait

# Ver últimas linhas
Get-Content storage\logs\laravel.log -Tail 20
```

## 📊 Resultado Esperado

### ✅ Sucesso Total

- Todos os testes passaram
- Nenhum erro no console
- Laravel logs limpos
- Respostas funcionando no Gmail

### ⚠️ Sucesso Parcial

- Alguns testes falharam
- Erros não críticos no console
- Funcionalidades principais funcionam

### ❌ Falha

- Testes críticos falharam
- Muitos erros no console
- Laravel com erros
- Funcionalidades não funcionam

---

**Tempo estimado**: 15-20 minutos  
**Última atualização**: Maio 2026
