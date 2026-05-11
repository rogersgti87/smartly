# 📝 Gerenciar Respostas na Extensão Chrome

## Visão Geral

A extensão Smartly agora permite **gerenciar respostas rápidas diretamente** no popup, incluindo suporte completo a **HTML**.

## 🎯 Funcionalidades

### 1. Listar Respostas
- Visualizar todas as respostas cadastradas
- Ver título, atalho, badges (HTML, Ativo/Inativo)
- Preview do conteúdo (primeiros 100 caracteres)

### 2. Criar Nova Resposta
- Título descritivo
- Atalho personalizado (ex: `/obrigado`)
- Conteúdo em texto simples ou HTML
- Checkbox para marcar como HTML
- Opção de ativar/desativar

### 3. Editar Resposta
- Modificar todos os campos
- Manter sincronização com backend
- Atualização automática no cache local

### 4. Excluir Resposta
- Confirmação antes de excluir
- Remoção imediata do backend e cache

## 📋 Como Usar

### Acessar Gerenciamento

1. **Abrir extensão**
   - Clique no ícone da extensão na barra
   - Ou use o atalho `Alt + Shift + S` (se configurado)

2. **Fazer login** (se não estiver logado)
   - Email: teste@teste.com
   - Senha: 123456

3. **Clicar em "📝 Gerenciar"**
   - Abre a tela de gerenciamento de respostas

### Criar Nova Resposta

1. **Clique em "+ Nova"**

2. **Preencha o formulário:**
   - **Título**: Nome descritivo da resposta
     - Exemplo: "Agradecimento inicial"
   
   - **Atalho**: Comando para inserir rapidamente
     - Exemplo: `/obrigado`
     - Use `/` no início para facilitar
   
   - **Conteúdo**: Texto ou HTML da resposta
     - Texto simples:
       ```
       Olá!
       
       Obrigado pelo contato.
       Retornaremos em breve.
       ```
     
     - HTML:
       ```html
       <p>Olá!</p>
       <p>Obrigado pelo <strong>contato</strong>.</p>
       <p>Retornaremos em <em>breve</em>.</p>
       ```

3. **Marque "Esta resposta contém HTML"** (se aplicável)
   - Ao marcar, o label muda para "Conteúdo HTML"
   - Ao desmarcar, volta para "Conteúdo"

4. **Marque "Ativa"** para a resposta aparecer no menu

5. **Clique em "Salvar"**

### Editar Resposta

1. Na lista de respostas, clique em **"✏️ Editar"**
2. Modifique os campos desejados
3. Clique em **"Salvar"**

### Excluir Resposta

1. Na lista de respostas, clique em **"🗑️ Excluir"**
2. Confirme a exclusão
3. A resposta será removida imediatamente

## 🎨 Suporte a HTML

### O que é HTML?

HTML permite formatar o texto com:
- **Negrito**: `<strong>texto</strong>` ou `<b>texto</b>`
- *Itálico*: `<em>texto</em>` ou `<i>texto</i>`
- Listas:
  ```html
  <ul>
    <li>Item 1</li>
    <li>Item 2</li>
  </ul>
  ```
- Links: `<a href="https://site.com">Clique aqui</a>`
- Parágrafos: `<p>Texto</p>`
- Quebras de linha: `<br>`

### Exemplos de Respostas HTML

#### 1. Resposta Formatada Simples

**Título**: Resposta com formatação  
**Atalho**: `/formatado`  
**HTML**: ✅ Marcado  
**Conteúdo**:
```html
<p>Olá!</p>
<p>Obrigado pelo <strong>contato</strong>.</p>
<p>Retornaremos em <em>até 24 horas</em>.</p>
<p>Atenciosamente,<br>
<strong>Equipe Suporte</strong></p>
```

#### 2. Lista de Itens

**Título**: Instruções de instalação  
**Atalho**: `/instalar`  
**HTML**: ✅ Marcado  
**Conteúdo**:
```html
<p>Para instalar, siga os passos:</p>
<ol>
  <li>Baixe o arquivo</li>
  <li>Execute o instalador</li>
  <li>Siga as instruções na tela</li>
</ol>
<p>Qualquer dúvida, estamos à disposição!</p>
```

#### 3. Resposta com Link

**Título**: Link para documentação  
**Atalho**: `/docs`  
**HTML**: ✅ Marcado  
**Conteúdo**:
```html
<p>Olá!</p>
<p>Você pode encontrar a documentação completa em:</p>
<p><a href="https://docs.exemplo.com">https://docs.exemplo.com</a></p>
<p>Qualquer dúvida, estamos à disposição!</p>
```

#### 4. Tabela Simples

**Título**: Horários de atendimento  
**Atalho**: `/horarios`  
**HTML**: ✅ Marcado  
**Conteúdo**:
```html
<p>Nossos horários de atendimento:</p>
<table border="1" cellpadding="5">
  <tr>
    <td><strong>Dia</strong></td>
    <td><strong>Horário</strong></td>
  </tr>
  <tr>
    <td>Segunda a Sexta</td>
    <td>9h às 18h</td>
  </tr>
  <tr>
    <td>Sábado</td>
    <td>9h às 12h</td>
  </tr>
</table>
```

## ⚙️ Sincronização

### Automática
- Ao criar/editar/excluir uma resposta, a extensão:
  1. Salva no backend (Laravel API)
  2. Atualiza o cache local
  3. Sincroniza automaticamente

### Manual
- Clique em **"🔄 Sincronizar"** para forçar atualização
- Útil se você editou respostas em outro dispositivo

## 🔄 Fluxo de Dados

```
Extensão Popup
    ↓ (criar/editar/excluir)
Laravel API
    ↓ (salvar no banco)
MySQL Database
    ↓ (retornar dados atualizados)
Extensão Cache Local
    ↓ (usar no Gmail)
Content Script
```

## 🎨 Interface

### Tela de Login
- Email e senha
- Botão "Entrar"

### Tela Principal (Conectado)
- Informações do usuário
- Botão "📝 Gerenciar" → Abre gerenciamento
- Botão "🔄 Sincronizar" → Atualiza respostas
- Botão "Sair" → Faz logout

### Tela de Gerenciamento
- Lista de respostas com:
  - Título
  - Atalho (badge azul)
  - Badges (HTML, Ativo/Inativo)
  - Preview do conteúdo
  - Botões "✏️ Editar" e "🗑️ Excluir"
- Botão "+ Nova" → Criar nova resposta
- Botão "← Voltar" → Volta para tela principal

### Tela de Formulário
- Campos:
  - Título (obrigatório)
  - Atalho (obrigatório)
  - Checkbox "Esta resposta contém HTML"
  - Conteúdo (obrigatório) - muda label conforme checkbox
  - Checkbox "Ativa"
- Botões:
  - "Salvar" → Salva e volta para lista
  - "Cancelar" → Cancela e volta para lista
  - "← Voltar" → Volta para lista

## 🐛 Troubleshooting

### Resposta não aparece no menu (Ctrl+Espaço)
1. Verifique se a resposta está marcada como "Ativa"
2. Clique em "🔄 Sincronizar" no popup
3. Recarregue a página do Gmail (F5)
4. Tente novamente

### HTML não está renderizando
1. Verifique se marcou "Esta resposta contém HTML"
2. Verifique se o HTML está correto (sem tags abertas)
3. Teste em um editor HTML online primeiro
4. Gmail pode remover algumas tags por segurança

### Erro ao salvar resposta
1. Verifique se está logado
2. Verifique se o Laravel está rodando
3. Veja o console do navegador (F12)
4. Veja os logs do Laravel: `storage/logs/laravel.log`

### Sessão expirada
1. Faça login novamente
2. Token expira após 24 horas (configurável no Laravel)
3. Sincronize as respostas após login

## 🔐 Segurança

### Token JWT
- Armazenado em `chrome.storage.local`
- Enviado em todas as requisições à API
- Expira automaticamente (configurável)

### Validações Backend
- Laravel valida token em cada requisição
- Middleware `GarantirEmpresaAtiva`
- Middleware `GarantirAssinaturaAtiva`
- Policies para autorização

### HTML Sanitização
- Gmail sanitiza HTML automaticamente
- Não permite scripts maliciosos
- Remove `<script>`, `<iframe>`, etc.

## 📊 Limites

### Por Plano

| Plano | Respostas | Usuários | Assinaturas |
|-------|-----------|----------|-------------|
| Básico | 10 | 1 | 1 |
| Profissional | 50 | 5 | 5 |
| Empresa | Ilimitado | Ilimitado | Ilimitado |

### Validação Backend
- Ao criar nova resposta, Laravel verifica limite do plano
- Se exceder, retorna erro 403
- Upgrade necessário para continuar

## 🎯 Próximos Recursos

- [ ] Categorias de respostas
- [ ] Busca/filtro de respostas
- [ ] Importar/exportar respostas
- [ ] Compartilhar respostas com equipe
- [ ] Estatísticas de uso
- [ ] Preview ao vivo do HTML
- [ ] Editor HTML visual (WYSIWYG)
- [ ] Templates prontos
- [ ] Variáveis dinâmicas ({nome}, {email})

## 📝 Exemplos Práticos

### 1. Atendimento ao Cliente

```html
<p>Olá, <strong>{nome}</strong>!</p>
<p>Obrigado por entrar em contato com a <strong>Smartly</strong>.</p>
<p>Recebemos sua solicitação e retornaremos em até <em>24 horas úteis</em>.</p>
<p>Caso tenha urgência, ligue: <strong>(11) 1234-5678</strong></p>
<p>Atenciosamente,<br>
<strong>Equipe de Suporte</strong></p>
```

### 2. Proposta Comercial

```html
<p>Prezado(a) <strong>{nome}</strong>,</p>
<p>Segue nossa proposta para o serviço solicitado:</p>
<table border="1" cellpadding="8">
  <tr>
    <td><strong>Item</strong></td>
    <td><strong>Valor</strong></td>
  </tr>
  <tr>
    <td>Plano Profissional</td>
    <td>R$ 49,90/mês</td>
  </tr>
</table>
<p>Validade da proposta: <em>7 dias</em></p>
<p>Ficamos à disposição!</p>
```

### 3. Follow-up

```html
<p>Olá!</p>
<p>Estou retornando seu contato sobre <strong>{assunto}</strong>.</p>
<p>Você ainda tem interesse no nosso serviço?</p>
<p>Responderei todas as suas dúvidas!</p>
<p>Aguardo seu retorno.</p>
```

## 🚀 Dicas de Uso

1. **Use atalhos curtos e memoráveis**
   - `/obrigado` em vez de `/agradecimento-inicial`
   - `/docs` em vez de `/documentacao-completa`

2. **Organize por categoria no título**
   - "Atendimento - Saudação inicial"
   - "Comercial - Proposta básica"
   - "Suporte - Instruções de instalação"

3. **Teste o HTML antes de salvar**
   - Use um editor online: https://html5-editor.net/
   - Copie e cole no campo de conteúdo

4. **Mantenha respostas curtas e objetivas**
   - Texto muito longo pode assustar o destinatário
   - Vá direto ao ponto

5. **Revise periodicamente**
   - Desative respostas não utilizadas
   - Atualize informações desatualizadas (telefones, links)

---

**Versão**: 2.0  
**Última atualização**: Maio 2026
