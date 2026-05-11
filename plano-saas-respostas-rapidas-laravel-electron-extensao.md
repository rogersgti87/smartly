# Plano de Desenvolvimento — SaaS de Respostas Rápidas com Laravel + Node/Electron + Extensão Chrome

## 1. Objetivo do projeto

Desenvolver um SaaS para gerenciamento de **respostas rápidas**, **templates**, **assinaturas de e-mail** e **planos de assinatura**, integrado ao **Asaas com pagamento somente via PIX**.

O sistema será composto por:

- Backend em Laravel;
- Aplicativo desktop em Node.js + Electron;
- Extensão mínima para Chrome/Edge usando Manifest V3;
- Integração com API Laravel;
- Integração com Asaas PIX;
- Gerenciamento de usuários, empresas, planos e assinaturas;
- Variáveis dinâmicas para substituição automática dentro dos templates.

O cliente deverá baixar um instalador do aplicativo desktop. O aplicativo ficará aberto no **tray** do Windows, permitindo gerenciar respostas rápidas e assinaturas. A extensão do navegador será usada para inserir os templates dentro do webmail.

---

## 2. Observações obrigatórias para o desenvolvimento

Estas regras devem ser seguidas durante todo o projeto.

### 2.1 Usar Node.js + Electron

O aplicativo desktop deverá ser desenvolvido com:

```text
Node.js
Electron
```

Não usar Python para o app desktop.

O Electron será responsável por:

- Criar o instalador;
- Abrir janela de login;
- Gerenciar templates;
- Gerenciar assinaturas;
- Ficar no tray;
- Evitar múltiplas instâncias;
- Sincronizar com a API Laravel;
- Exibir status da assinatura;
- Exibir cobrança PIX;
- Fazer comunicação com a extensão, se necessário.

---

### 2.2 Usar a pasta raiz do projeto

Não criar subpasta separada como:

```text
/backend
/frontend
/chrome-extension
/desktop-app
```

Usar a **pasta raiz do projeto** para concentrar o Laravel e os arquivos principais.

A estrutura deve ser parecida com:

```text
/
├── app/
├── bootstrap/
├── config/
├── database/
├── docs/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── vendor/
├── node_modules/
├── electron/
├── extensao/
├── package.json
├── composer.json
├── manifest.json
├── artisan
└── README.md
```

Observação:

- O Laravel continua usando sua estrutura padrão.
- Os arquivos do Electron podem ficar em `/electron`.
- Os arquivos da extensão podem ficar em `/extensao`.
- O projeto inteiro deve ser controlado em um único repositório.
- Não criar um projeto separado para extensão ou app desktop.

---

### 2.3 Criar documentação na pasta `docs`

Criar a documentação do projeto dentro da pasta:

```text
/docs
```

Arquivos mínimos:

```text
/docs/01-visao-geral.md
/docs/02-arquitetura.md
/docs/03-banco-de-dados.md
/docs/04-rotas-api.md
/docs/05-controllers.md
/docs/06-services.md
/docs/07-migrations.md
/docs/08-extensao-chrome.md
/docs/09-electron.md
/docs/10-asaas-pix.md
/docs/11-regras-de-negocio.md
/docs/12-instalacao.md
/docs/13-publicacao.md
/docs/14-checklist.md
```

A documentação deve explicar:

- Tabelas;
- Campos;
- Relacionamentos;
- Rotas;
- Controllers;
- Services;
- Middlewares;
- Policies;
- Migrations;
- Models;
- Fluxos do Asaas;
- Fluxos da extensão;
- Fluxos do Electron;
- Fluxo de instalação;
- Fluxo de publicação;
- Critérios de aceite.

---

### 2.4 Usar nomes em português Brasil

Todas as tabelas, rotas, migrations, controllers, models, services e arquivos internos devem usar nomes em **português Brasil** sempre que possível.

Exemplos:

```text
empresas
usuarios_empresas
planos
assinaturas
respostas_rapidas
assinaturas_email
clientes_asaas
pagamentos_asaas
```

Exemplos de controllers:

```text
AutenticacaoController
EmpresaController
PlanoController
AssinaturaController
RespostaRapidaController
AssinaturaEmailController
WebhookAsaasController
PagamentoAsaasController
UsuarioController
```

Exemplos de services:

```text
AsaasServico
AssinaturaServico
LimitePlanoServico
VariavelTemplateServico
```

Exemplos de rotas:

```text
/api/autenticacao/login
/api/autenticacao/sair
/api/eu
/api/planos
/api/assinatura
/api/assinatura/checkout-pix
/api/respostas-rapidas
/api/assinaturas-email
/api/webhooks/asaas
```

Na extensão Chrome, usar nomes em português também:

```text
gerenciador-respostas.js
substituidor-variaveis.js
provedor-webmail.js
cliente-api.js
autenticacao.js
assinaturas-email.js
```

---

## 3. Arquitetura geral

```text
Laravel SaaS
├── Empresas
├── Usuários
├── Planos
├── Assinaturas
├── Respostas rápidas
├── Assinaturas de e-mail
├── Integração Asaas PIX
├── Webhooks
└── API REST

Node.js + Electron
├── Login
├── Tray
├── Janela de gerenciamento
├── Cache local
├── Sincronização com API
├── Controle de instância única
├── Cobrança PIX
└── Comunicação com extensão

Extensão Chrome/Edge
├── Manifest V3
├── Content script
├── Botão no webmail
├── Detecção de editor
├── Inserção de template
├── Substituição por atalho
└── Variáveis dinâmicas
```

---

## 4. Fluxo principal do sistema

```text
Cliente instala o aplicativo desktop
↓
Aplicativo abre tela de login
↓
Usuário informa e-mail e senha
↓
Electron chama API Laravel
↓
API retorna token de autenticação
↓
Electron salva token localmente
↓
App fica ativo no tray
↓
Usuário acessa o webmail no Chrome/Edge
↓
Extensão detecta campo de resposta
↓
Usuário usa atalho ou botão de templates
↓
Extensão busca templates no cache/API/app local
↓
Variáveis são substituídas
↓
Texto é inserido no webmail
```

---

## 5. Backend Laravel

### 5.1 Stack

```text
Laravel 12 ou versão atual estável
PHP 8.2+
MySQL/MariaDB
Laravel Sanctum
Laravel Queue
Laravel Scheduler
Bootstrap 5
API REST
```

### 5.2 Autenticação

Usar Laravel Sanctum para autenticação por token.

Fluxo:

```text
Usuário envia e-mail e senha
↓
Laravel valida credenciais
↓
Laravel cria token Sanctum
↓
Token é retornado para Electron/extensão
↓
Token é enviado nas próximas requisições via Bearer Token
```

Exemplo de retorno:

```json
{
  "token": "TOKEN_SANCTUM",
  "usuario": {
    "id": 1,
    "nome": "Roger",
    "email": "roger@email.com"
  },
  "empresa": {
    "id": 1,
    "nome": "Minha Empresa"
  },
  "assinatura": {
    "status": "ativa",
    "plano": "Profissional"
  }
}
```

---

## 6. Multiempresa / SaaS

### 6.1 Modelo

Usar `empresa_id` em todas as tabelas que armazenam dados do cliente.

Tabelas principais:

```text
empresas
usuarios_empresas
planos
assinaturas
respostas_rapidas
assinaturas_email
clientes_asaas
pagamentos_asaas
```

### 6.2 Regras

- Todo usuário pertence a uma ou mais empresas.
- Cada resposta rápida pertence a uma empresa.
- Cada resposta rápida pode ser pessoal ou compartilhada.
- O usuário comum só gerencia suas próprias respostas.
- Administrador/owner pode gerenciar templates compartilhados.
- Plano define limites.
- Assinatura vencida bloqueia criação/edição.
- Dados nunca podem vazar entre empresas.
- Toda query deve filtrar por `empresa_id`.

---

## 7. Banco de dados

## 7.1 Tabela `empresas`

Migration sugerida:

```php
Schema::create('empresas', function (Blueprint $table) {
    $table->id();
    $table->string('nome');
    $table->string('documento')->nullable();
    $table->string('email')->nullable();
    $table->string('telefone')->nullable();
    $table->boolean('ativo')->default(true);
    $table->timestamps();
});
```

---

## 7.2 Tabela `usuarios_empresas`

```php
Schema::create('usuarios_empresas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->string('perfil')->default('usuario');
    $table->boolean('ativo')->default(true);
    $table->timestamps();

    $table->unique(['empresa_id', 'user_id']);
});
```

Perfis:

```text
dono
administrador
usuario
```

---

## 7.3 Tabela `planos`

```php
Schema::create('planos', function (Blueprint $table) {
    $table->id();
    $table->string('nome');
    $table->string('slug')->unique();
    $table->decimal('valor', 10, 2);
    $table->integer('limite_usuarios')->default(1);
    $table->integer('limite_respostas')->default(20);
    $table->integer('limite_assinaturas_email')->default(3);
    $table->boolean('permite_respostas_compartilhadas')->default(false);
    $table->boolean('ativo')->default(true);
    $table->timestamps();
});
```

---

## 7.4 Tabela `assinaturas`

```php
Schema::create('assinaturas', function (Blueprint $table) {
    $table->id();

    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
    $table->foreignId('plano_id')->constrained('planos')->restrictOnDelete();

    $table->string('status')->default('pendente');

    $table->date('data_inicio')->nullable();
    $table->date('data_fim')->nullable();
    $table->date('proximo_vencimento')->nullable();

    $table->string('asaas_cliente_id')->nullable();
    $table->string('asaas_assinatura_id')->nullable();

    $table->timestamps();
});
```

Status:

```text
pendente
ativa
vencida
cancelada
expirada
```

---

## 7.5 Tabela `respostas_rapidas`

```php
Schema::create('respostas_rapidas', function (Blueprint $table) {
    $table->id();

    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

    $table->string('titulo');
    $table->string('atalho', 80);
    $table->longText('conteudo');

    $table->boolean('compartilhada')->default(false);
    $table->boolean('ativa')->default(true);

    $table->integer('ordem')->default(0);

    $table->timestamps();

    $table->index(['empresa_id', 'user_id']);
    $table->index(['empresa_id', 'atalho']);
});
```

Regras:

```text
user_id preenchido = resposta pessoal
compartilhada = true = disponível para todos da empresa
atalho deve começar com /
atalho não pode ter espaços
atalho deve ser único por usuário dentro da empresa
```

---

## 7.6 Tabela `assinaturas_email`

```php
Schema::create('assinaturas_email', function (Blueprint $table) {
    $table->id();

    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

    $table->string('titulo');
    $table->longText('conteudo_html');
    $table->boolean('padrao')->default(false);
    $table->boolean('ativa')->default(true);

    $table->timestamps();

    $table->index(['empresa_id', 'user_id']);
});
```

---

## 7.7 Tabela `clientes_asaas`

```php
Schema::create('clientes_asaas', function (Blueprint $table) {
    $table->id();

    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();

    $table->string('asaas_cliente_id')->unique();

    $table->string('nome');
    $table->string('email')->nullable();
    $table->string('cpf_cnpj')->nullable();
    $table->string('telefone')->nullable();

    $table->json('resposta_original')->nullable();

    $table->timestamps();
});
```

---

## 7.8 Tabela `pagamentos_asaas`

```php
Schema::create('pagamentos_asaas', function (Blueprint $table) {
    $table->id();

    $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
    $table->foreignId('assinatura_id')->nullable()->constrained('assinaturas')->nullOnDelete();

    $table->string('asaas_pagamento_id')->unique();
    $table->string('asaas_cliente_id')->nullable();

    $table->decimal('valor', 10, 2);
    $table->date('data_vencimento')->nullable();

    $table->string('tipo_cobranca')->default('PIX');
    $table->string('status')->default('PENDENTE');

    $table->text('pix_copia_cola')->nullable();
    $table->text('pix_qrcode_base64')->nullable();

    $table->json('resposta_original')->nullable();
    $table->json('payload_webhook')->nullable();

    $table->timestamps();

    $table->index(['empresa_id', 'status']);
});
```

---

## 8. Planos sugeridos

Criar seeder `PlanoSeeder`.

```text
Básico
- R$ 19,90/mês
- 1 usuário
- 30 respostas rápidas
- 3 assinaturas de e-mail
- sem templates compartilhados

Profissional
- R$ 39,90/mês
- 3 usuários
- 150 respostas rápidas
- 10 assinaturas de e-mail
- templates compartilhados

Empresa
- R$ 79,90/mês
- 10 usuários
- 500 respostas rápidas
- 30 assinaturas de e-mail
- templates compartilhados
```

---

## 9. Rotas da API

Arquivo:

```text
routes/api.php
```

### 9.1 Rotas públicas

```php
Route::post('/autenticacao/login', [AutenticacaoController::class, 'login']);
Route::post('/autenticacao/cadastro', [CadastroController::class, 'store']);
Route::post('/webhooks/asaas', [WebhookAsaasController::class, 'handle']);
```

### 9.2 Rotas autenticadas

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/eu', [EuController::class, 'show']);

    Route::get('/planos', [PlanoController::class, 'index']);

    Route::get('/assinatura', [AssinaturaController::class, 'show']);
    Route::post('/assinatura/checkout-pix', [AssinaturaController::class, 'checkoutPix']);

    Route::apiResource('/respostas-rapidas', RespostaRapidaController::class);
    Route::apiResource('/assinaturas-email', AssinaturaEmailController::class);

    Route::post('/respostas-rapidas/preview', [RespostaRapidaPreviewController::class, 'preview']);

    Route::post('/autenticacao/sair', [AutenticacaoController::class, 'sair']);
});
```

---

## 10. Controllers

Criar:

```text
app/Http/Controllers/Api/AutenticacaoController.php
app/Http/Controllers/Api/CadastroController.php
app/Http/Controllers/Api/EuController.php
app/Http/Controllers/Api/PlanoController.php
app/Http/Controllers/Api/AssinaturaController.php
app/Http/Controllers/Api/RespostaRapidaController.php
app/Http/Controllers/Api/AssinaturaEmailController.php
app/Http/Controllers/Api/RespostaRapidaPreviewController.php
app/Http/Controllers/Api/WebhookAsaasController.php
```

---

## 11. Models

Criar:

```text
app/Models/Empresa.php
app/Models/UsuarioEmpresa.php
app/Models/Plano.php
app/Models/Assinatura.php
app/Models/RespostaRapida.php
app/Models/AssinaturaEmail.php
app/Models/ClienteAsaas.php
app/Models/PagamentoAsaas.php
```

Observação:

O model `User` padrão do Laravel pode continuar como `User`, mas os relacionamentos e métodos devem usar nomes em português quando possível.

---

## 12. Services

Criar:

```text
app/Services/Asaas/AsaasServico.php
app/Services/AssinaturaServico.php
app/Services/LimitePlanoServico.php
app/Services/VariavelTemplateServico.php
app/Services/RespostaRapidaServico.php
```

---

## 13. Middlewares

Criar:

```text
GarantirEmpresaAtiva
GarantirAssinaturaAtiva
```

Regras:

```text
- Empresa inativa bloqueia acesso.
- Assinatura pendente/vencida/cancelada bloqueia criação e edição.
- Listagem de planos e checkout PIX continuam disponíveis.
```

---

## 14. Policies

Criar:

```text
RespostaRapidaPolicy
AssinaturaEmailPolicy
EmpresaPolicy
AssinaturaPolicy
```

Regras:

```text
- Usuário só acessa dados da própria empresa.
- Usuário comum só edita seus próprios registros.
- Administrador pode gerenciar registros compartilhados.
- Dono pode gerenciar assinatura e cobrança.
```

---

## 15. Integração Asaas PIX

### 15.1 `.env`

```env
ASAAS_AMBIENTE=sandbox
ASAAS_API_KEY=
ASAAS_URL_SANDBOX=https://sandbox.asaas.com/api/v3
ASAAS_URL_PRODUCAO=https://api.asaas.com/v3
ASAAS_WEBHOOK_TOKEN=
```

### 15.2 Métodos do `AsaasServico`

```php
criarCliente(array $dados): array
criarCobrancaPix(array $dados): array
buscarPagamento(string $pagamentoId): array
buscarQrCodePix(string $pagamentoId): array
cancelarPagamento(string $pagamentoId): array
```

### 15.3 Fluxo do checkout PIX

```text
Usuário escolhe plano
↓
Backend verifica empresa
↓
Backend cria/localiza cliente no Asaas
↓
Backend cria cobrança PIX
↓
Backend busca QR Code PIX
↓
Backend salva pagamento em pagamentos_asaas
↓
Backend retorna QR Code e copia e cola
↓
Usuário paga
↓
Asaas chama webhook
↓
Backend ativa assinatura
```

### 15.4 Endpoint

```text
POST /api/assinatura/checkout-pix
```

Payload:

```json
{
  "plano_id": 2
}
```

Resposta:

```json
{
  "pagamento_id": 10,
  "status": "PENDENTE",
  "valor": "39.90",
  "data_vencimento": "2026-05-09",
  "pix_copia_cola": "000201...",
  "pix_qrcode_base64": "data:image/png;base64,..."
}
```

### 15.5 Webhook Asaas

Endpoint:

```text
POST /api/webhooks/asaas
```

Eventos mínimos:

```text
PAYMENT_CREATED
PAYMENT_RECEIVED
PAYMENT_CONFIRMED
PAYMENT_OVERDUE
PAYMENT_DELETED
PAYMENT_REFUNDED
```

Quando pagamento for confirmado:

```text
1. Localizar pagamento por asaas_pagamento_id.
2. Atualizar status.
3. Ativar assinatura.
4. Definir data_inicio.
5. Definir data_fim.
6. Definir proximo_vencimento.
7. Liberar uso do sistema.
```

Quando pagamento estiver vencido:

```text
1. Atualizar status do pagamento.
2. Marcar assinatura como vencida.
3. Bloquear criação/edição.
```

---

## 16. Respostas rápidas

### 16.1 Campos

```text
titulo
atalho
conteudo
compartilhada
ativa
ordem
```

### 16.2 Exemplo

```json
{
  "titulo": "Boleto enviado",
  "atalho": "/boleto",
  "conteudo": "Olá {primeiro_nome}, tudo bem?\n\nSegue o boleto solicitado.\n\nAtenciosamente,\n{email_remetente}",
  "compartilhada": false,
  "ativa": true
}
```

### 16.3 Regras

```text
- Atalho deve começar com /
- Atalho não pode ter espaço
- Atalho deve ser único por usuário na empresa
- Template compartilhado só pode ser criado por administrador/dono
- Respeitar limite do plano
- Usuário sem assinatura ativa não cria/edita
```

---

## 17. Assinaturas de e-mail

### 17.1 Campos

```text
titulo
conteudo_html
padrao
ativa
```

### 17.2 Exemplo

```html
<p>Atenciosamente,</p>
<p>
    <strong>{nome}</strong><br>
    {email_remetente}
</p>
```

### 17.3 Regras

```text
- Cada usuário pode ter uma assinatura padrão.
- Ao definir uma como padrão, desmarcar as demais.
- Respeitar limite do plano.
- Permitir inserir manualmente pelo Electron ou pela extensão.
```

---

## 18. Variáveis dinâmicas

### 18.1 Variáveis obrigatórias

```text
{nome}
{primeiro_nome}
{ultimo_nome}
{email_remetente}
{email_destinatario}
{data_atual}
{hora_atual}
{data_hora_atual}
```

### 18.2 Significado

```text
{nome}
Nome completo identificado do destinatário.

{primeiro_nome}
Primeira palavra do nome.

{ultimo_nome}
Última palavra do nome.

{email_remetente}
E-mail da conta remetente.

{email_destinatario}
E-mail do destinatário principal.

{data_atual}
Data atual em formato brasileiro.

{hora_atual}
Hora atual.

{data_hora_atual}
Data e hora atual.
```

### 18.3 Arquivo na extensão

Criar:

```text
/extensao/substituidor-variaveis.js
```

Exemplo:

```js
function substituirVariaveis(conteudo, contexto) {
    const agora = new Date();

    const dataAtual = agora.toLocaleDateString('pt-BR');
    const horaAtual = agora.toLocaleTimeString('pt-BR', {
        hour: '2-digit',
        minute: '2-digit'
    });

    const nome = contexto.nome || '';
    const partesNome = nome.trim().split(/\s+/);

    const primeiroNome = partesNome[0] || '';
    const ultimoNome = partesNome.length > 1 ? partesNome[partesNome.length - 1] : '';

    return conteudo
        .replaceAll('{nome}', nome)
        .replaceAll('{primeiro_nome}', primeiroNome)
        .replaceAll('{ultimo_nome}', ultimoNome)
        .replaceAll('{email_remetente}', contexto.emailRemetente || '')
        .replaceAll('{email_destinatario}', contexto.emailDestinatario || '')
        .replaceAll('{data_atual}', dataAtual)
        .replaceAll('{hora_atual}', horaAtual)
        .replaceAll('{data_hora_atual}', `${dataAtual} ${horaAtual}`);
}
```

---

## 19. Aplicativo Desktop com Node.js + Electron

## 19.1 Estrutura

Criar dentro da raiz:

```text
/electron
├── principal.js
├── preload.js
├── bandeja.js
├── janela-principal.js
├── instancia-unica.js
├── atualizador.js
├── armazenamento-local.js
├── comunicacao-api.js
└── comunicacao-extensao.js
```

### 19.2 `package.json`

Na raiz do projeto:

```json
{
  "scripts": {
    "electron:dev": "electron electron/principal.js",
    "electron:build": "electron-builder",
    "dev": "vite",
    "build": "vite build"
  },
  "devDependencies": {
    "electron": "^latest",
    "electron-builder": "^latest"
  },
  "dependencies": {
    "axios": "^latest",
    "electron-store": "^latest"
  }
}
```

### 19.3 Funcionalidades do Electron

```text
[ ] Login.
[ ] Logout.
[ ] Salvar token localmente.
[ ] Sincronizar templates.
[ ] Sincronizar assinaturas de e-mail.
[ ] Exibir status da assinatura.
[ ] Exibir plano atual.
[ ] Exibir cobrança PIX.
[ ] Gerenciar respostas rápidas.
[ ] Gerenciar assinaturas.
[ ] Ficar no tray.
[ ] Minimizar para tray ao fechar.
[ ] Evitar múltiplas instâncias.
[ ] Ao abrir novamente, focar janela já existente.
[ ] Opção Sair para encerrar de verdade.
```

---

## 19.4 Tray

Menu no ícone do tray:

```text
Respostas Rápidas
├── Abrir painel
├── Buscar resposta rápida
├── Sincronizar agora
├── Status: Online
├── Plano atual
├── Minha assinatura
└── Sair
```

Comportamento:

```text
- Ao fechar no X, esconder a janela.
- App continua rodando no tray.
- Ao clicar no ícone, abrir painel.
- Ao clicar em Sair, encerrar app.
```

---

## 19.5 Evitar abrir duas vezes

Implementar com `app.requestSingleInstanceLock()`.

Arquivo:

```text
/electron/instancia-unica.js
```

Exemplo:

```js
const { app } = require('electron');

function configurarInstanciaUnica(janelaPrincipalCallback) {
    const bloqueio = app.requestSingleInstanceLock();

    if (!bloqueio) {
        app.quit();
        return false;
    }

    app.on('second-instance', () => {
        const janela = janelaPrincipalCallback();

        if (janela) {
            if (janela.isMinimized()) {
                janela.restore();
            }

            janela.show();
            janela.focus();
        }
    });

    return true;
}

module.exports = {
    configurarInstanciaUnica
};
```

---

## 19.6 Armazenamento local

Usar `electron-store` ou SQLite.

Para MVP:

```text
electron-store
```

Salvar:

```text
token
usuario
empresa
assinatura
templates_cache
assinaturas_email_cache
ultima_sincronizacao
```

Nunca salvar senha.

---

## 19.7 Comunicação com API

Arquivo:

```text
/electron/comunicacao-api.js
```

Métodos:

```js
login(email, senha)
sair()
buscarUsuario()
listarRespostasRapidas()
criarRespostaRapida(dados)
editarRespostaRapida(id, dados)
excluirRespostaRapida(id)
listarAssinaturasEmail()
criarAssinaturaEmail(dados)
editarAssinaturaEmail(id, dados)
excluirAssinaturaEmail(id)
buscarAssinatura()
checkoutPix(planoId)
```

---

## 20. Extensão Chrome/Edge

### 20.1 Estrutura

Criar dentro da raiz:

```text
/extensao
├── manifest.json
├── background.js
├── content.js
├── content.css
├── popup.html
├── popup.js
├── cliente-api.js
├── autenticacao.js
├── gerenciador-respostas.js
├── assinaturas-email.js
├── substituidor-variaveis.js
├── provedor-webmail.js
└── assets/
    ├── icone-16.png
    ├── icone-48.png
    └── icone-128.png
```

### 20.2 Manifest V3

```json
{
  "manifest_version": 3,
  "name": "Respostas Rápidas",
  "version": "1.0.0",
  "description": "Gerenciador de respostas rápidas e assinaturas para webmail.",
  "permissions": [
    "storage",
    "activeTab",
    "scripting"
  ],
  "host_permissions": [
    "https://api.seudominio.com.br/*",
    "https://webmail.seudominio.com.br/*"
  ],
  "action": {
    "default_popup": "popup.html",
    "default_title": "Respostas Rápidas"
  },
  "background": {
    "service_worker": "background.js"
  },
  "content_scripts": [
    {
      "matches": [
        "https://webmail.seudominio.com.br/*"
      ],
      "js": [
        "content.js"
      ],
      "css": [
        "content.css"
      ]
    }
  ],
  "icons": {
    "16": "assets/icone-16.png",
    "48": "assets/icone-48.png",
    "128": "assets/icone-128.png"
  }
}
```

### 20.3 Funções obrigatórias da extensão

```text
[ ] Login ou conexão com Electron.
[ ] Salvar token em chrome.storage.local, se necessário.
[ ] Listar respostas rápidas.
[ ] Buscar resposta rápida.
[ ] Inserir resposta no webmail.
[ ] Detectar atalhos como /boleto + TAB.
[ ] Substituir variáveis.
[ ] Inserir assinatura de e-mail.
[ ] Capturar e-mail remetente.
[ ] Capturar e-mail destinatário.
[ ] Capturar nome do destinatário, se possível.
```

---

## 21. Comunicação Electron + Extensão

Existem duas possibilidades.

### 21.1 Opção A — Extensão conversa direto com API Laravel

Mais simples para MVP.

```text
Extensão
↓
API Laravel
```

Vantagens:

```text
- Mais simples.
- Menos integração local.
- Menos risco no instalador.
```

Desvantagens:

```text
- O Electron não é necessário para inserir templates.
- Pode duplicar lógica entre Electron e extensão.
```

### 21.2 Opção B — Extensão conversa com Electron via Native Messaging

Mais profissional.

```text
Extensão
↓
Native Messaging
↓
Electron
↓
API Laravel
```

Vantagens:

```text
- Electron centraliza login e cache.
- Extensão fica mínima.
- Cliente gerencia tudo pelo app instalado.
```

Desvantagens:

```text
- Mais complexo.
- Precisa registrar Native Messaging Host no sistema.
- Instalação precisa ser bem controlada.
```

### 21.3 Recomendação

Para MVP:

```text
Começar com Opção A.
```

Para versão profissional:

```text
Evoluir para Opção B.
```

---

## 22. Botão flutuante no webmail

A extensão deve injetar botão no webmail:

```text
Respostas
```

Ao clicar:

```text
- Abrir painel lateral.
- Mostrar campo de busca.
- Mostrar templates.
- Mostrar assinaturas.
- Botão inserir.
```

---

## 23. Atalhos no webmail

Exemplo:

```text
/boleto + TAB
```

Fluxo:

```text
1. Usuário digita /boleto no editor.
2. Usuário pressiona TAB.
3. Extensão detecta o atalho antes do cursor.
4. Busca template correspondente.
5. Captura contexto do webmail.
6. Substitui variáveis.
7. Remove o atalho digitado.
8. Insere o texto final.
```

---

## 24. Provedor de webmail

Criar:

```text
/extensao/provedor-webmail.js
```

Métodos:

```js
detectarProvedor()
obterEditor()
obterEmailRemetente()
obterEmailDestinatario()
obterNomeDestinatario()
inserirConteudo(conteudo)
```

Seletores genéricos:

```js
const seletoresEditor = [
    'textarea',
    '[contenteditable="true"]',
    '[role="textbox"]'
];
```

---

## 25. Painel web Laravel

Criar painel web mínimo usando Bootstrap 5.

Rotas web:

```text
/login
/cadastro
/dashboard
/respostas-rapidas
/assinaturas-email
/planos
/cobranca
/admin/empresas
/admin/usuarios
/admin/planos
/admin/assinaturas
```

Telas mínimas:

```text
Dashboard
Planos
Cobranca PIX
Respostas rápidas
Assinaturas de e-mail
Usuários
Empresas
```

---

## 26. Regras de segurança

### 26.1 Backend

```text
[ ] Rate limit no login.
[ ] Sanctum para token.
[ ] Revogar token no logout.
[ ] Validar empresa_id em todas as consultas.
[ ] Validar assinatura ativa.
[ ] Validar limites do plano.
[ ] Validar token do webhook Asaas.
[ ] Nunca expor chave Asaas ao frontend/extensão/Electron.
[ ] Criar logs de pagamento.
```

### 26.2 Electron

```text
[ ] Não salvar senha.
[ ] Salvar apenas token.
[ ] Permitir logout.
[ ] Limpar token ao sair.
[ ] Validar sessão ao abrir.
[ ] Não armazenar chave Asaas.
```

### 26.3 Extensão

```text
[ ] Pedir o mínimo de permissões.
[ ] Restringir host_permissions ao webmail configurado.
[ ] Não armazenar senha.
[ ] Não conter chave Asaas.
[ ] Não ler páginas fora do escopo permitido.
```

---

## 27. Documentação obrigatória

Criar os arquivos em `/docs`.

### 27.1 `/docs/01-visao-geral.md`

Deve conter:

```text
Objetivo do projeto
Público-alvo
Problema resolvido
Componentes do sistema
Resumo do fluxo
```

### 27.2 `/docs/02-arquitetura.md`

Deve conter:

```text
Arquitetura Laravel
Arquitetura Electron
Arquitetura Extensão
Fluxo de comunicação
Decisão sobre Native Messaging
```

### 27.3 `/docs/03-banco-de-dados.md`

Deve conter:

```text
Lista de tabelas
Campos de cada tabela
Relacionamentos
Regras de empresa_id
Índices recomendados
```

### 27.4 `/docs/04-rotas-api.md`

Deve conter:

```text
Rota
Método
Controller
Autenticação obrigatória
Payload
Resposta esperada
```

### 27.5 `/docs/05-controllers.md`

Deve conter:

```text
Lista de controllers
Responsabilidade de cada controller
Métodos principais
```

### 27.6 `/docs/06-services.md`

Deve conter:

```text
Lista de services
Responsabilidades
Métodos
Fluxos internos
```

### 27.7 `/docs/07-migrations.md`

Deve conter:

```text
Ordem das migrations
Campos
Tipos
Relacionamentos
Observações
```

### 27.8 `/docs/08-extensao-chrome.md`

Deve conter:

```text
Estrutura da extensão
Manifest
Permissões
Content script
Botão flutuante
Atalhos
Variáveis
```

### 27.9 `/docs/09-electron.md`

Deve conter:

```text
Estrutura Electron
Tray
Instância única
Login
Cache local
Build
Instalador
```

### 27.10 `/docs/10-asaas-pix.md`

Deve conter:

```text
Configuração
Criar cliente
Criar cobrança PIX
Buscar QR Code
Webhook
Eventos
Ativação da assinatura
```

### 27.11 `/docs/11-regras-de-negocio.md`

Deve conter:

```text
Regras de plano
Regras de assinatura
Regras de template
Regras de usuário
Regras de empresa
Regras de cobrança
```

### 27.12 `/docs/12-instalacao.md`

Deve conter:

```text
Instalação Laravel
Instalação dependências Node
Configuração .env
Rodar migrations
Rodar seeders
Instalar extensão manualmente
Rodar Electron em desenvolvimento
```

### 27.13 `/docs/13-publicacao.md`

Deve conter:

```text
Build Laravel
Build Electron
Gerar instalador
Publicar extensão não listada
Configurar produção
Configurar Asaas produção
```

### 27.14 `/docs/14-checklist.md`

Deve conter checklist completo de testes.

---

## 28. Ordem recomendada de desenvolvimento

### Fase 1 — Laravel base

```text
[ ] Criar migrations.
[ ] Criar models.
[ ] Criar seeders.
[ ] Instalar Sanctum.
[ ] Criar autenticação API.
[ ] Criar vínculo usuário/empresa.
[ ] Criar middleware de empresa ativa.
[ ] Criar middleware de assinatura ativa.
```

### Fase 2 — Templates e assinaturas

```text
[ ] CRUD respostas rápidas.
[ ] CRUD assinaturas de e-mail.
[ ] Validação de atalhos.
[ ] Policies.
[ ] Limites por plano.
[ ] Preview de variáveis.
```

### Fase 3 — Asaas PIX

```text
[ ] Criar AsaasServico.
[ ] Criar cliente no Asaas.
[ ] Criar cobrança PIX.
[ ] Buscar QR Code.
[ ] Criar webhook.
[ ] Atualizar pagamento.
[ ] Ativar assinatura.
```

### Fase 4 — Electron

```text
[ ] Configurar Electron.
[ ] Criar janela principal.
[ ] Criar login.
[ ] Salvar token.
[ ] Criar tray.
[ ] Implementar instância única.
[ ] Criar tela de respostas rápidas.
[ ] Criar tela de assinaturas.
[ ] Criar tela de cobrança.
[ ] Criar sincronização com API.
```

### Fase 5 — Extensão

```text
[ ] Criar manifest.
[ ] Criar popup.
[ ] Criar content script.
[ ] Criar botão flutuante.
[ ] Detectar editor.
[ ] Inserir conteúdo.
[ ] Detectar atalhos.
[ ] Substituir variáveis.
[ ] Integrar com API ou Electron.
```

### Fase 6 — Documentação

```text
[ ] Criar pasta docs.
[ ] Documentar banco.
[ ] Documentar rotas.
[ ] Documentar controllers.
[ ] Documentar services.
[ ] Documentar Electron.
[ ] Documentar extensão.
[ ] Documentar Asaas.
[ ] Documentar instalação.
```

### Fase 7 — Testes e publicação

```text
[ ] Testar login.
[ ] Testar plano.
[ ] Testar checkout PIX.
[ ] Testar webhook.
[ ] Testar assinatura ativa.
[ ] Testar bloqueio de assinatura vencida.
[ ] Testar respostas rápidas.
[ ] Testar assinaturas de e-mail.
[ ] Testar Electron no tray.
[ ] Testar instância única.
[ ] Testar extensão no webmail.
[ ] Gerar instalador.
[ ] Publicar extensão como não listada.
```

---

## 29. Critérios de aceite

### 29.1 Backend

```text
[ ] Usuário cadastra conta.
[ ] Usuário faz login.
[ ] API retorna token.
[ ] Usuário lista planos.
[ ] Usuário gera cobrança PIX.
[ ] Webhook atualiza pagamento.
[ ] Assinatura é ativada.
[ ] Usuário cria resposta rápida.
[ ] Usuário edita resposta rápida.
[ ] Usuário exclui resposta rápida.
[ ] Usuário cria assinatura de e-mail.
[ ] Usuário define assinatura padrão.
[ ] Limites por plano funcionam.
[ ] Dados respeitam empresa_id.
```

### 29.2 Electron

```text
[ ] App abre login.
[ ] App salva token.
[ ] App fica no tray.
[ ] App minimiza para tray.
[ ] App não abre duplicado.
[ ] Segunda abertura foca janela existente.
[ ] App lista templates.
[ ] App cria/edita/exclui templates.
[ ] App lista assinaturas de e-mail.
[ ] App cria/edita/exclui assinaturas.
[ ] App mostra plano atual.
[ ] App mostra cobrança PIX.
[ ] App faz logout.
```

### 29.3 Extensão

```text
[ ] Extensão instala manualmente.
[ ] Extensão detecta webmail.
[ ] Botão flutuante aparece.
[ ] Extensão lista templates.
[ ] Extensão insere template.
[ ] Atalho /exemplo + TAB funciona.
[ ] Variáveis são substituídas.
[ ] Assinatura é inserida.
[ ] Logout limpa dados locais.
```

---

## 30. Prompt direto para o agent

```text
Você é um desenvolvedor full stack especialista em Laravel, Node.js, Electron, Chrome Extension Manifest V3 e integração com Asaas.

Desenvolva um SaaS de respostas rápidas para webmail com backend em Laravel, aplicativo desktop em Node.js + Electron e extensão mínima para Chrome/Edge.

Use a pasta raiz do projeto. Não crie subprojetos separados como backend, frontend, desktop-app ou chrome-extension. O Laravel deve permanecer na estrutura padrão da raiz. Os arquivos do Electron devem ficar em /electron e os arquivos da extensão devem ficar em /extensao.

Crie toda a documentação dentro da pasta /docs.

Use nomes em português Brasil para tabelas, rotas, controllers, migrations, models, services, arquivos da extensão e arquivos do Electron sempre que possível.

O sistema deve ter:
- empresas
- usuários vinculados a empresas
- planos
- assinaturas
- respostas rápidas
- assinaturas de e-mail
- integração Asaas PIX
- aplicativo Electron com tray
- controle para não abrir duas instâncias
- extensão Chrome para inserir respostas no webmail

Use Laravel Sanctum para autenticação via token.

Implemente multiempresa usando empresa_id.

Crie as tabelas:
- empresas
- usuarios_empresas
- planos
- assinaturas
- respostas_rapidas
- assinaturas_email
- clientes_asaas
- pagamentos_asaas

Crie API REST para:
- login
- logout
- dados do usuário logado
- planos
- checkout PIX
- assinatura atual
- CRUD de respostas rápidas
- CRUD de assinaturas de e-mail
- preview de variáveis
- webhook Asaas

Implemente integração Asaas:
- criar cliente
- criar cobrança PIX
- recuperar QR Code PIX
- receber webhook
- ativar assinatura após pagamento confirmado
- bloquear uso quando assinatura estiver vencida/cancelada

O app Electron deve:
- abrir tela de login
- ficar no tray
- minimizar para tray ao fechar
- não permitir duas instâncias abertas
- ao clicar no executável novamente, abrir/focar a janela existente
- gerenciar respostas rápidas
- gerenciar assinaturas de e-mail
- mostrar plano e assinatura
- mostrar QR Code PIX
- sincronizar dados com a API Laravel

A extensão Chrome deve usar Manifest V3 e conter:
- content script no webmail
- botão flutuante
- detecção do editor de resposta
- substituição de atalhos como /boleto + TAB
- inserção de templates
- inserção de assinatura
- substituição de variáveis

As variáveis obrigatórias são:
{nome}
{primeiro_nome}
{ultimo_nome}
{email_remetente}
{email_destinatario}
{data_atual}
{hora_atual}
{data_hora_atual}

Nunca coloque chave da API Asaas no Electron nem na extensão. Toda comunicação com Asaas deve ocorrer somente no backend Laravel.

Entregue migrations, models, controllers, services, routes, middlewares, policies, seeders, arquivos Electron, arquivos da extensão, documentação em /docs e instruções de instalação/publicação.
```

---

## 31. Recomendação final

Para o MVP, desenvolver nesta ordem:

```text
1. Laravel + API + Sanctum.
2. Planos e assinatura.
3. Asaas PIX.
4. CRUD de respostas rápidas.
5. CRUD de assinaturas de e-mail.
6. Electron com tray e instância única.
7. Extensão Chrome mínima.
8. Teste real no webmail.
9. Documentação completa.
10. Instalador e publicação.
```

A versão inicial pode permitir que a extensão converse diretamente com a API Laravel. Depois, em uma versão mais avançada, a extensão pode se comunicar com o Electron via Native Messaging.
