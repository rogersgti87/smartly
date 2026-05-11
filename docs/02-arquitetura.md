# 02 - Arquitetura do Sistema

## Visão Geral

O sistema Smartly é composto por três componentes principais que se comunicam através de uma API REST:

```
┌─────────────────┐         ┌─────────────────┐
│   Electron      │◄────────┤   Laravel API   │
│   Desktop App   │  HTTP   │   + Sanctum     │
└─────────────────┘         └────────┬────────┘
                                     │
                                     │ HTTP
                                     │
┌─────────────────┐                 │
│   Chrome        │◄────────────────┘
│   Extension     │
└─────────────────┘
```

## Arquitetura Laravel (Backend)

### Camadas

1. **Routes** (`routes/api.php`)
   - Define endpoints da API
   - Agrupa rotas por funcionalidade
   - Aplica middlewares de autenticação e autorização

2. **Controllers** (`app/Http/Controllers/Api/`)
   - Recebe requisições HTTP
   - Valida entrada de dados
   - Chama services para lógica de negócio
   - Retorna respostas JSON

3. **Services** (`app/Services/`)
   - Contém lógica de negócio
   - Faz integração com APIs externas (Asaas)
   - Executa operações complexas
   - Reutilizável entre controllers

4. **Models** (`app/Models/`)
   - Representa tabelas do banco de dados
   - Define relacionamentos entre entidades
   - Contém métodos auxiliares específicos

5. **Policies** (`app/Policies/`)
   - Define regras de autorização
   - Garante que usuários só acessem seus próprios dados
   - Valida perfis (dono, admin, usuário)

6. **Middlewares** (`app/Http/Middleware/`)
   - `GarantirEmpresaAtiva`: Valida empresa ativa
   - `GarantirAssinaturaAtiva`: Bloqueia uso se assinatura vencida

### Fluxo de Requisição

```
Request
  ↓
Routes (api.php)
  ↓
Middlewares (auth:sanctum, empresa.ativa, assinatura.ativa)
  ↓
Controller
  ↓
Policy (autorização)
  ↓
Service (lógica de negócio)
  ↓
Model (banco de dados)
  ↓
Response (JSON)
```

## Arquitetura Electron (Desktop App)

### Estrutura de Arquivos

```
electron/
├── principal.js           # Entry point
├── preload.js            # Context bridge
├── janela-principal.js   # Window management
├── bandeja.js            # Tray icon
├── instancia-unica.js    # Single instance lock
├── armazenamento-local.js # electron-store
└── comunicacao-api.js    # HTTP client
```

### Processo Principal vs Renderer

- **Processo Principal**: Gerencia janelas, tray, sistema
- **Processo Renderer**: Renderiza interface (HTML/CSS/JS)
- **Preload**: Ponte segura entre principal e renderer

### Comunicação

```
Renderer Process
    ↓ (IPC)
Preload (contextBridge)
    ↓
Principal Process
    ↓ (HTTP)
Laravel API
```

## Arquitetura Extensão Chrome

### Componentes

1. **Manifest V3** (`manifest.json`)
   - Define permissões
   - Registra scripts
   - Configura service worker

2. **Background Service Worker** (`background.js`)
   - Sempre ativo
   - Gerencia eventos globais

3. **Content Scripts** (`content.js`)
   - Injetado nas páginas do webmail
   - Acessa e manipula DOM
   - Detecta atalhos de teclado

4. **Popup** (`popup.html`)
   - Interface de ações rápidas
   - Mostra status de conexão

### Fluxo de Dados

```
Content Script
    ↓
Detecta Atalho
    ↓
Busca Template (Cache/API)
    ↓
Substitui Variáveis
    ↓
Insere no Editor
```

## Integração Asaas

```
Laravel
  ↓
Cria Cliente Asaas
  ↓
Cria Cobrança PIX
  ↓
Retorna QR Code
  ↓
Cliente Paga
  ↓
Asaas envia Webhook
  ↓
Laravel ativa Assinatura
```

## Decisão sobre Native Messaging

**Opção Escolhida para MVP: Extensão conversa direto com API Laravel**

### Vantagens
- Mais simples de implementar
- Menos pontos de falha
- Funciona sem app desktop rodando

### Para Versão Futura
- Implementar Native Messaging
- Electron centraliza login e cache
- Extensão fica mínima
- Mais seguro

## Segurança

- Token Sanctum com expiração
- HTTPS obrigatório em produção
- Chave Asaas NUNCA exposta ao frontend
- Validação de `empresa_id` em todas queries
- Policies para autorização
- Webhook com token de validação
