# 04 - Rotas da API

## Base URL

```
http://localhost:8000/api
```

## Rotas Públicas

### Autenticação

#### POST `/autenticacao/login`

Realiza login e retorna token Sanctum.

**Payload:**
```json
{
  "email": "usuario@email.com",
  "password": "senha123"
}
```

**Resposta (200):**
```json
{
  "token": "TOKEN_SANCTUM",
  "usuario": {
    "id": 1,
    "nome": "João Silva",
    "email": "joao@email.com"
  },
  "empresa": {
    "id": 1,
    "nome": "Minha Empresa",
    "perfil": "dono"
  },
  "assinatura": {
    "status": "ativa",
    "plano": "Profissional",
    "data_fim": "2026-06-09"
  }
}
```

#### POST `/autenticacao/cadastro`

Cadastra novo usuário e empresa.

**Payload:**
```json
{
  "nome": "João Silva",
  "email": "joao@email.com",
  "password": "senha123",
  "password_confirmation": "senha123",
  "empresa_nome": "Minha Empresa",
  "empresa_documento": "12345678000100",
  "empresa_telefone": "(11) 99999-9999"
}
```

**Resposta (201):**
```json
{
  "message": "Cadastro realizado com sucesso!",
  "token": "TOKEN_SANCTUM",
  "usuario": { ... },
  "empresa": { ... }
}
```

### Webhook

#### POST `/webhooks/asaas`

Recebe notificações do Asaas.

**Headers:**
```
asaas-access-token: TOKEN_CONFIGURADO
```

**Payload:**
```json
{
  "event": "PAYMENT_RECEIVED",
  "payment": {
    "id": "pay_123",
    "status": "RECEIVED",
    ...
  }
}
```

**Resposta (200):**
```json
{
  "message": "Webhook processado com sucesso."
}
```

## Rotas Autenticadas

Todas as rotas abaixo requerem:

**Header:**
```
Authorization: Bearer TOKEN_SANCTUM
```

### Usuário

#### GET `/eu`

Retorna dados do usuário logado.

**Resposta (200):**
```json
{
  "usuario": { ... },
  "empresa": { ... },
  "assinatura": { ... },
  "limites": {
    "usuarios": { "usado": 2, "limite": 3, "disponivel": 1 },
    "respostas": { "usado": 45, "limite": 150, "disponivel": 105 },
    "assinaturas_email": { "usado": 5, "limite": 10, "disponivel": 5 },
    "permite_compartilhadas": true
  }
}
```

#### POST `/autenticacao/sair`

Faz logout e revoga token.

**Resposta (200):**
```json
{
  "message": "Logout realizado com sucesso."
}
```

### Planos

#### GET `/planos`

Lista todos os planos ativos.

**Resposta (200):**
```json
{
  "planos": [
    {
      "id": 1,
      "nome": "Básico",
      "slug": "basico",
      "valor": "19.90",
      "limite_usuarios": 1,
      "limite_respostas": 30,
      "limite_assinaturas_email": 3,
      "permite_respostas_compartilhadas": false
    }
  ]
}
```

### Assinatura

#### GET `/assinatura`

Retorna assinatura ativa da empresa.

**Middlewares:** `empresa.ativa`

**Resposta (200):**
```json
{
  "assinatura": {
    "status": "ativa",
    "plano": {
      "id": 2,
      "nome": "Profissional",
      "valor": "39.90"
    },
    "data_inicio": "2026-04-09",
    "data_fim": "2026-05-09",
    "proximo_vencimento": "2026-05-09"
  }
}
```

#### POST `/assinatura/checkout-pix`

Cria cobrança PIX para assinatura.

**Middlewares:** `empresa.ativa`

**Payload:**
```json
{
  "plano_id": 2
}
```

**Resposta (201):**
```json
{
  "message": "Cobrança PIX criada com sucesso!",
  "pagamento_id": 10,
  "status": "PENDING",
  "valor": "39.90",
  "data_vencimento": "2026-05-10",
  "pix_copia_cola": "00020126...",
  "pix_qrcode_base64": "data:image/png;base64,..."
}
```

### Respostas Rápidas

**Middlewares:** `empresa.ativa`, `assinatura.ativa`

#### GET `/respostas-rapidas`

Lista respostas rápidas do usuário.

**Resposta (200):**
```json
{
  "respostas": [
    {
      "id": 1,
      "titulo": "Boleto Enviado",
      "atalho": "/boleto",
      "conteudo": "Olá {primeiro_nome}...",
      "compartilhada": false,
      "ordem": 0,
      "eh_pessoal": true
    }
  ]
}
```

#### POST `/respostas-rapidas`

Cria nova resposta rápida.

**Payload:**
```json
{
  "titulo": "Boleto Enviado",
  "atalho": "/boleto",
  "conteudo": "Olá {primeiro_nome}, segue o boleto...",
  "compartilhada": false,
  "ordem": 0
}
```

**Resposta (201):**
```json
{
  "message": "Resposta rápida criada com sucesso!",
  "resposta": { ... }
}
```

#### GET `/respostas-rapidas/{id}`

Busca resposta específica.

**Resposta (200):**
```json
{
  "resposta": { ... }
}
```

#### PUT `/respostas-rapidas/{id}`

Atualiza resposta rápida.

**Payload:**
```json
{
  "titulo": "Novo Título",
  "conteudo": "Novo conteúdo..."
}
```

**Resposta (200):**
```json
{
  "message": "Resposta rápida atualizada com sucesso!",
  "resposta": { ... }
}
```

#### DELETE `/respostas-rapidas/{id}`

Exclui resposta rápida.

**Resposta (200):**
```json
{
  "message": "Resposta rápida excluída com sucesso!"
}
```

#### POST `/respostas-rapidas/preview`

Faz preview de template com variáveis substituídas.

**Payload:**
```json
{
  "conteudo": "Olá {primeiro_nome}, hoje é {data_atual}",
  "contexto": {
    "nome": "João da Silva"
  }
}
```

**Resposta (200):**
```json
{
  "original": "Olá {primeiro_nome}, hoje é {data_atual}",
  "preview": "Olá João, hoje é 09/05/2026",
  "variaveis_disponiveis": { ... }
}
```

### Assinaturas de E-mail

**Middlewares:** `empresa.ativa`, `assinatura.ativa`

#### GET `/assinaturas-email`

Lista assinaturas de e-mail do usuário.

#### POST `/assinaturas-email`

Cria nova assinatura de e-mail.

#### GET `/assinaturas-email/{id}`

Busca assinatura específica.

#### PUT `/assinaturas-email/{id}`

Atualiza assinatura de e-mail.

#### DELETE `/assinaturas-email/{id}`

Exclui assinatura de e-mail.

## Códigos de Resposta

- **200**: Sucesso
- **201**: Criado com sucesso
- **400**: Requisição inválida
- **401**: Não autenticado
- **402**: Assinatura vencida/pendente
- **403**: Não autorizado
- **404**: Não encontrado
- **422**: Erro de validação
- **500**: Erro interno do servidor
