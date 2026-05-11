# 📦 Como Distribuir a Extensão Smartly

## Opção 1: Compactar e Enviar (Recomendado)

### Passo 1: Compactar a Extensão

**No Windows (PowerShell):**

```powershell
cd C:\laragon\www\smartly
.\COMPACTAR_EXTENSAO.ps1
```

Isso criará o arquivo `distribuicao/smartly-extensao-v1.0.0.zip`.

**Ou manualmente:**
1. Abra a pasta `extensao/`
2. Selecione todos os arquivos DENTRO da pasta
3. Clique com botão direito → "Enviar para" → "Pasta compactada (zipada)"
4. Renomeie para `smartly-extensao-v1.0.0.zip`

### Passo 2: Distribuir o ZIP

Envie o arquivo `.zip` por:
- **Email**
- **Google Drive / OneDrive / Dropbox**
- **Pen drive**
- **Rede local**
- **Servidor web**

### Passo 3: Instalar em Outros PCs

**No PC de destino:**

1. **Descompactar o ZIP**
   - Clique com botão direito no ZIP
   - "Extrair tudo..."
   - Escolha uma pasta permanente (ex: `C:\Programas\SmartlyExtensao\`)

2. **Instalar no Chrome**
   - Abra Chrome
   - Digite: `chrome://extensions/`
   - Ative **"Modo do desenvolvedor"** (canto superior direito)
   - Clique **"Carregar sem compactação"**
   - Selecione a pasta descompactada
   - ✅ Extensão instalada!

3. **Fazer Login**
   - Clique no ícone da extensão
   - Email e senha do sistema
   - Pronto!

---

## Opção 2: Chrome Web Store (Oficial)

Para distribuir oficialmente na Chrome Web Store:

### Requisitos
- Conta de desenvolvedor do Chrome ($5 taxa única)
- Ícones da extensão (16x16, 48x48, 128x128)
- Screenshots e descrição
- Política de privacidade

### Passos

1. **Criar conta de desenvolvedor**
   - Acesse: https://chrome.google.com/webstore/devconsole
   - Pague a taxa de $5
   - Aceite os termos

2. **Preparar a extensão**
   - Adicionar ícones em `extensao/assets/`
   - Atualizar `manifest.json` com ícones
   - Criar screenshots da extensão
   - Escrever descrição detalhada

3. **Fazer upload**
   - No Developer Dashboard, clique "New Item"
   - Faça upload do ZIP
   - Preencha todos os campos:
     - Nome
     - Descrição
     - Screenshots
     - Categoria
     - Política de privacidade
   - Enviar para revisão

4. **Aguardar aprovação**
   - Revisão leva 1-3 dias úteis
   - Após aprovação, extensão fica disponível publicamente
   - Usuários instalam com 1 clique

### Vantagens da Chrome Web Store
- ✅ Instalação com 1 clique
- ✅ Atualizações automáticas
- ✅ Maior confiança dos usuários
- ✅ Sem necessidade de "Modo desenvolvedor"

### Desvantagens
- ❌ Taxa de $5
- ❌ Processo de revisão
- ❌ Requer documentação completa
- ❌ Política de privacidade obrigatória

---

## Opção 3: Servidor Web Interno

Para empresas com servidor interno:

### Configuração

1. **Hospedar o ZIP no servidor**
   ```
   https://intranet.empresa.com/downloads/smartly-extensao.zip
   ```

2. **Criar página de instalação**
   ```html
   <!DOCTYPE html>
   <html>
   <head>
       <title>Instalar Extensão Smartly</title>
   </head>
   <body>
       <h1>Extensão Smartly</h1>
       <ol>
           <li><a href="smartly-extensao.zip">Baixar extensão</a></li>
           <li>Descompactar o arquivo</li>
           <li>Abrir chrome://extensions/</li>
           <li>Ativar "Modo do desenvolvedor"</li>
           <li>Carregar sem compactação</li>
       </ol>
   </body>
   </html>
   ```

3. **Instruções para usuários**
   - Enviar link por email
   - Suporte por chat/telefone

---

## Opção 4: Google Workspace (Empresas)

Para empresas com Google Workspace (G Suite):

### Vantagens
- Instalação automática para todos os usuários
- Gerenciamento centralizado
- Políticas de grupo

### Como Fazer

1. **Admin Console**
   - Acesse: https://admin.google.com
   - Apps → Chrome → Configurações

2. **Adicionar extensão**
   - "Apps e extensões"
   - "Adicionar app ou extensão"
   - Upload do ZIP ou URL da Chrome Web Store
   - Aplicar a todas as unidades organizacionais

3. **Instalação automática**
   - Extensão aparece automaticamente no Chrome de todos os usuários
   - Sem necessidade de instalação manual

---

## 📋 Checklist de Distribuição

### Antes de Distribuir

- [ ] Testar extensão completamente
- [ ] Criar ícones (16x16, 48x48, 128x128)
- [ ] Atualizar versão no `manifest.json`
- [ ] Compactar com script `COMPACTAR_EXTENSAO.ps1`
- [ ] Testar ZIP em outro PC
- [ ] Criar documentação para usuários finais

### Arquivo ZIP Deve Conter

- [ ] `manifest.json`
- [ ] `popup.html` e `popup.js`
- [ ] `content.js` e `content.css`
- [ ] `background.js`
- [ ] `cliente-api.js`
- [ ] Outros arquivos `.js`
- [ ] Ícones (se houver)

### Documentação para Usuários

- [ ] Como instalar
- [ ] Como fazer login
- [ ] Como usar (atalhos)
- [ ] Suporte/contato

---

## 🔒 Segurança

### Boas Práticas

1. **Não compartilhar via links públicos**
   - Use links privados ou autenticação

2. **Verificar integridade**
   - Gerar hash do ZIP
   - Verificar no destino

3. **Controle de versão**
   - Sempre incluir versão no nome do arquivo
   - Manter histórico de versões

4. **Atualizações**
   - Informar usuários sobre novas versões
   - Facilitar processo de atualização

---

## 🆕 Atualizar Extensão Instalada

### Para Usuários Finais

**Se instalada manualmente:**
1. Baixar novo ZIP
2. Descompactar na mesma pasta (substituir arquivos)
3. Em `chrome://extensions/`, clicar no botão "Atualizar" da extensão

**Se instalada pela Chrome Web Store:**
- Atualização automática em até 24 horas

### Versionamento

No `manifest.json`:
```json
{
  "version": "1.0.0",
  "version_name": "1.0.0 Beta"
}
```

Aumente a versão a cada atualização:
- `1.0.0` → `1.0.1` (correção de bug)
- `1.0.1` → `1.1.0` (nova funcionalidade)
- `1.1.0` → `2.0.0` (mudança grande)

---

## 📊 Monitoramento

### Estatísticas de Uso

Se publicar na Chrome Web Store:
- Número de instalações
- Avaliações e comentários
- Relatórios de erros

### Feedback dos Usuários

- Email de suporte
- Formulário de feedback
- Canal no Slack/Teams

---

## 🎯 Resumo: Melhor Método por Cenário

| Cenário | Melhor Opção |
|---------|--------------|
| Poucos PCs (1-10) | **ZIP + Email** |
| Empresa pequena (10-50) | **Servidor Web Interno** |
| Empresa média (50-200) | **Google Workspace** |
| Empresa grande (200+) | **Google Workspace** |
| Produto público | **Chrome Web Store** |

---

## 📞 Suporte

Após distribuir, prepare:
1. **FAQ** - Perguntas frequentes
2. **Vídeo tutorial** - Como instalar e usar
3. **Email de suporte** - suporte@empresa.com
4. **Documentação online** - Site ou Wiki

---

## ✅ Exemplo de Email de Distribuição

```
Assunto: Nova Extensão Chrome - Smartly Respostas Rápidas

Olá!

Estamos lançando a extensão Smartly para Chrome, que permite inserir
respostas rápidas no Gmail e Outlook.

📥 COMO INSTALAR:

1. Baixe: [Link para o ZIP]
2. Descompacte em uma pasta permanente
3. Abra chrome://extensions/
4. Ative "Modo do desenvolvedor"
5. Clique "Carregar sem compactação"
6. Selecione a pasta descompactada

🔑 LOGIN:
- Email: seu.email@empresa.com
- Senha: (mesma do sistema)

📖 DOCUMENTAÇÃO:
[Link para guia de uso]

❓ DÚVIDAS:
Entre em contato: suporte@empresa.com

Atenciosamente,
Equipe TI
```

---

**Última atualização**: Maio 2026  
**Versão da extensão**: 1.0.0
