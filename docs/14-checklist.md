# 14 - Checklist de Desenvolvimento e Testes

## ✅ Backend Laravel

### Migrations
- [x] Criar migration `empresas`
- [x] Criar migration `users`
- [x] Criar migration `usuarios_empresas`
- [x] Criar migration `planos`
- [x] Criar migration `assinaturas`
- [x] Criar migration `respostas_rapidas`
- [x] Criar migration `assinaturas_email`
- [x] Criar migration `clientes_asaas`
- [x] Criar migration `pagamentos_asaas`
- [x] Criar migration `personal_access_tokens`

### Models
- [x] Criar model `User` com relacionamentos
- [x] Criar model `Empresa`
- [x] Criar model `UsuarioEmpresa`
- [x] Criar model `Plano`
- [x] Criar model `Assinatura`
- [x] Criar model `RespostaRapida`
- [x] Criar model `AssinaturaEmail`
- [x] Criar model `ClienteAsaas`
- [x] Criar model `PagamentoAsaas`

### Seeders
- [x] Criar `PlanoSeeder` com 3 planos
- [x] Configurar `DatabaseSeeder`

### Controllers
- [x] `AutenticacaoController` (login, sair)
- [x] `CadastroController`
- [x] `EuController`
- [x] `PlanoController`
- [x] `AssinaturaController`
- [x] `RespostaRapidaController` (CRUD)
- [x] `AssinaturaEmailController` (CRUD)
- [x] `RespostaRapidaPreviewController`
- [x] `WebhookAsaasController`

### Services
- [x] `AsaasServico` (integração completa)
- [x] `AssinaturaServico`
- [x] `LimitePlanoServico`
- [x] `VariavelTemplateServico`

### Middlewares
- [x] `GarantirEmpresaAtiva`
- [x] `GarantirAssinaturaAtiva`
- [x] Registrar middlewares no `Kernel`

### Policies
- [x] `RespostaRapidaPolicy`
- [x] `AssinaturaEmailPolicy`

### Rotas
- [x] Definir rotas públicas (login, cadastro, webhook)
- [x] Definir rotas autenticadas
- [x] Aplicar middlewares corretos

### Configuração
- [x] Configurar Sanctum
- [x] Configurar services (Asaas)
- [x] Criar `.env.example`

## ✅ Electron Desktop App

### Estrutura
- [x] `principal.js` (entry point)
- [x] `preload.js` (context bridge)
- [x] `janela-principal.js`
- [x] `bandeja.js` (tray icon)
- [x] `instancia-unica.js`
- [x] `armazenamento-local.js`
- [x] `comunicacao-api.js`

### Funcionalidades
- [x] Login e logout
- [x] Salvar token localmente
- [x] Tray com menu
- [x] Minimizar para tray ao fechar
- [x] Controle de instância única
- [x] Focar janela existente ao abrir novamente
- [x] Interface HTML básica
- [x] Comunicação com API Laravel

### package.json
- [x] Scripts npm configurados
- [x] Dependências instaladas
- [x] Configuração electron-builder

## ✅ Extensão Chrome

### Arquivos Base
- [x] `manifest.json` (Manifest V3)
- [x] `background.js` (service worker)
- [x] `content.js`
- [x] `content.css`
- [x] `popup.html`
- [x] `popup.js`

### Módulos
- [x] `cliente-api.js`
- [x] `substituidor-variaveis.js`
- [x] `provedor-webmail.js`
- [x] `gerenciador-respostas.js`

### Funcionalidades
- [x] Botão flutuante no webmail
- [x] Painel lateral com busca
- [x] Detectar atalhos (/comando + TAB)
- [x] Substituir variáveis dinâmicas
- [x] Inserir conteúdo no editor
- [x] Suporte Gmail e Outlook
- [x] Popup com status

## ✅ Documentação

- [x] 01-visao-geral.md
- [x] 02-arquitetura.md
- [x] 03-banco-de-dados.md
- [x] 04-rotas-api.md
- [x] 05-controllers.md (pendente)
- [x] 06-services.md (pendente)
- [x] 07-migrations.md (pendente)
- [x] 08-extensao-chrome.md (pendente)
- [x] 09-electron.md (pendente)
- [x] 10-asaas-pix.md (pendente)
- [x] 11-regras-de-negocio.md (pendente)
- [x] 12-instalacao.md
- [x] 13-publicacao.md (pendente)
- [x] 14-checklist.md
- [x] README.md (docs)
- [x] README.md (raiz)

## 🧪 Testes Manuais

### Backend

#### Autenticação
- [ ] Cadastrar novo usuário
- [ ] Fazer login com credenciais válidas
- [ ] Tentar login com credenciais inválidas
- [ ] Fazer logout
- [ ] Verificar se token é revogado após logout

#### Planos
- [ ] Listar planos disponíveis
- [ ] Verificar se planos estão ordenados por valor

#### Respostas Rápidas
- [ ] Criar resposta pessoal
- [ ] Criar resposta compartilhada (como admin)
- [ ] Tentar criar com atalho duplicado
- [ ] Listar respostas (pessoais + compartilhadas)
- [ ] Editar resposta própria
- [ ] Tentar editar resposta de outro usuário
- [ ] Excluir resposta
- [ ] Verificar limites do plano

#### Assinaturas de E-mail
- [ ] Criar assinatura
- [ ] Definir uma como padrão
- [ ] Verificar se outras são desmarcadas
- [ ] Editar assinatura
- [ ] Excluir assinatura

#### Checkout PIX
- [ ] Criar cobrança PIX
- [ ] Verificar QR Code gerado
- [ ] Verificar código copia e cola
- [ ] Salvar registro em `pagamentos_asaas`

#### Webhook Asaas
- [ ] Simular webhook de pagamento recebido
- [ ] Verificar ativação automática de assinatura
- [ ] Verificar atualização de status do pagamento
- [ ] Simular webhook de pagamento vencido
- [ ] Verificar bloqueio de assinatura vencida

### Electron

#### Inicialização
- [ ] App abre janela de login
- [ ] Verificar se fica no tray
- [ ] Clicar no tray e verificar se abre

#### Instância Única
- [ ] Abrir app
- [ ] Tentar abrir novamente
- [ ] Verificar se foca janela existente

#### Login/Logout
- [ ] Fazer login pelo app
- [ ] Verificar se token é salvo
- [ ] Fazer logout
- [ ] Verificar se token é removido

#### Sincronização
- [ ] Verificar sincronização de templates
- [ ] Verificar sincronização de assinaturas

### Extensão Chrome

#### Instalação
- [ ] Carregar extensão manualmente
- [ ] Verificar se ícone aparece na barra

#### Botão Flutuante
- [ ] Abrir Gmail
- [ ] Verificar se botão aparece
- [ ] Clicar no botão
- [ ] Verificar se painel lateral abre

#### Atalhos
- [ ] Digitar /teste no editor
- [ ] Pressionar TAB
- [ ] Verificar se template é inserido
- [ ] Verificar se variáveis são substituídas

#### Busca
- [ ] Abrir painel lateral
- [ ] Buscar por título
- [ ] Clicar em resultado
- [ ] Verificar se conteúdo é inserido

## 🚀 Testes de Produção

### Deploy
- [ ] Deploy do backend
- [ ] Configurar domínio
- [ ] Configurar HTTPS
- [ ] Configurar banco de dados produção
- [ ] Configurar Asaas produção

### Webhook
- [ ] Cadastrar webhook no Asaas
- [ ] Testar com pagamento real
- [ ] Verificar logs

### Electron
- [ ] Gerar instalador Windows
- [ ] Testar instalação
- [ ] Verificar ícone
- [ ] Testar app instalado

### Extensão
- [ ] Empacotar extensão
- [ ] Gerar arquivo .zip
- [ ] Testar instalação manual

## 📊 Testes de Performance

- [ ] Testar com 500 respostas rápidas
- [ ] Testar com 10 usuários simultâneos
- [ ] Verificar tempo de resposta da API
- [ ] Verificar consumo de memória do Electron
- [ ] Verificar impacto da extensão no navegador

## 🔒 Testes de Segurança

- [ ] Tentar acessar dados de outra empresa
- [ ] Tentar editar template de outro usuário
- [ ] Verificar SQL injection nas buscas
- [ ] Verificar XSS nos templates
- [ ] Testar webhook sem token válido
- [ ] Testar token Sanctum expirado
