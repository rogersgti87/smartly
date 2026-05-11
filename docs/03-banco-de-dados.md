# 03 - Banco de Dados

## Diagrama de Relacionamentos

```
users ──────┬──────► usuarios_empresas ────► empresas
            │                                     │
            │                                     ├──► assinaturas ──► planos
            │                                     │          │
            ├──► respostas_rapidas ◄──────────────┤          │
            │                                     │          │
            └──► assinaturas_email ◄──────────────┤          │
                                                  │          │
                                                  ├──► clientes_asaas
                                                  │
                                                  └──► pagamentos_asaas
```

## Tabelas

### 1. `empresas`

Armazena dados das empresas (clientes do SaaS).

| Campo      | Tipo         | Descrição                    |
|------------|--------------|------------------------------|
| id         | bigint PK    | ID único                     |
| nome       | varchar(255) | Nome da empresa              |
| documento  | varchar(255) | CPF/CNPJ (nullable)          |
| email      | varchar(255) | E-mail da empresa (nullable) |
| telefone   | varchar(255) | Telefone (nullable)          |
| ativo      | boolean      | Empresa ativa? (default: 1)  |
| created_at | timestamp    | Data de criação              |
| updated_at | timestamp    | Data de atualização          |

### 2. `users`

Usuários do sistema (padrão Laravel).

| Campo              | Tipo         | Descrição              |
|--------------------|--------------|------------------------|
| id                 | bigint PK    | ID único               |
| name               | varchar(255) | Nome completo          |
| email              | varchar(255) | E-mail (unique)        |
| email_verified_at  | timestamp    | Verificação de e-mail  |
| password           | varchar(255) | Senha (hash)           |
| ativo              | boolean      | Usuário ativo?         |
| remember_token     | varchar(100) | Token de sessão        |
| created_at         | timestamp    | Data de criação        |
| updated_at         | timestamp    | Data de atualização    |

### 3. `usuarios_empresas`

Relacionamento many-to-many entre usuários e empresas.

| Campo      | Tipo         | Descrição                                |
|------------|--------------|------------------------------------------|
| id         | bigint PK    | ID único                                 |
| empresa_id | bigint FK    | FK para empresas (cascade on delete)     |
| user_id    | bigint FK    | FK para users (cascade on delete)        |
| perfil     | varchar(255) | 'dono', 'administrador', 'usuario'       |
| ativo      | boolean      | Vínculo ativo? (default: 1)              |
| created_at | timestamp    | Data de criação                          |
| updated_at | timestamp    | Data de atualização                      |

**Índices:**
- UNIQUE (`empresa_id`, `user_id`)

### 4. `planos`

Planos de assinatura disponíveis.

| Campo                           | Tipo          | Descrição                               |
|---------------------------------|---------------|-----------------------------------------|
| id                              | bigint PK     | ID único                                |
| nome                            | varchar(255)  | Nome do plano                           |
| slug                            | varchar(255)  | Slug único (ex: 'basico')               |
| valor                           | decimal(10,2) | Valor mensal                            |
| limite_usuarios                 | integer       | Limite de usuários                      |
| limite_respostas                | integer       | Limite de respostas rápidas             |
| limite_assinaturas_email        | integer       | Limite de assinaturas de e-mail         |
| permite_respostas_compartilhadas| boolean       | Permite templates compartilhados?       |
| ativo                           | boolean       | Plano ativo? (default: 1)               |
| created_at                      | timestamp     | Data de criação                         |
| updated_at                      | timestamp     | Data de atualização                     |

**Índices:**
- UNIQUE (`slug`)

### 5. `assinaturas`

Assinaturas das empresas aos planos.

| Campo                 | Tipo         | Descrição                                  |
|-----------------------|--------------|--------------------------------------------|
| id                    | bigint PK    | ID único                                   |
| empresa_id            | bigint FK    | FK para empresas (cascade on delete)       |
| plano_id              | bigint FK    | FK para planos (restrict on delete)        |
| status                | varchar(255) | 'pendente', 'ativa', 'vencida', 'cancelada'|
| data_inicio           | date         | Data de início (nullable)                  |
| data_fim              | date         | Data de fim (nullable)                     |
| proximo_vencimento    | date         | Próximo vencimento (nullable)              |
| asaas_cliente_id      | varchar(255) | ID do cliente no Asaas (nullable)          |
| asaas_assinatura_id   | varchar(255) | ID da assinatura no Asaas (nullable)       |
| created_at            | timestamp    | Data de criação                            |
| updated_at            | timestamp    | Data de atualização                        |

**Índices:**
- INDEX (`empresa_id`, `status`)

### 6. `respostas_rapidas`

Templates de respostas rápidas.

| Campo         | Tipo         | Descrição                                |
|---------------|--------------|------------------------------------------|
| id            | bigint PK    | ID único                                 |
| empresa_id    | bigint FK    | FK para empresas (cascade on delete)     |
| user_id       | bigint FK    | FK para users (null on delete, nullable) |
| titulo        | varchar(255) | Título da resposta                       |
| atalho        | varchar(80)  | Atalho (ex: /boleto)                     |
| conteudo      | longtext     | Conteúdo do template                     |
| compartilhada | boolean      | Compartilhada com toda empresa?          |
| ativa         | boolean      | Resposta ativa? (default: 1)             |
| ordem         | integer      | Ordem de exibição (default: 0)           |
| created_at    | timestamp    | Data de criação                          |
| updated_at    | timestamp    | Data de atualização                      |

**Índices:**
- INDEX (`empresa_id`, `user_id`)
- INDEX (`empresa_id`, `atalho`)

**Regras:**
- `user_id` NULL = resposta compartilhada
- `compartilhada` = true = disponível para todos da empresa

### 7. `assinaturas_email`

Assinaturas de e-mail dos usuários.

| Campo          | Tipo         | Descrição                            |
|----------------|--------------|--------------------------------------|
| id             | bigint PK    | ID único                             |
| empresa_id     | bigint FK    | FK para empresas (cascade on delete) |
| user_id        | bigint FK    | FK para users (cascade on delete)    |
| titulo         | varchar(255) | Título da assinatura                 |
| conteudo_html  | longtext     | HTML da assinatura                   |
| padrao         | boolean      | É a assinatura padrão? (default: 0)  |
| ativa          | boolean      | Assinatura ativa? (default: 1)       |
| created_at     | timestamp    | Data de criação                      |
| updated_at     | timestamp    | Data de atualização                  |

**Índices:**
- INDEX (`empresa_id`, `user_id`)

### 8. `clientes_asaas`

Clientes cadastrados no Asaas.

| Campo             | Tipo         | Descrição                            |
|-------------------|--------------|--------------------------------------|
| id                | bigint PK    | ID único                             |
| empresa_id        | bigint FK    | FK para empresas (cascade on delete) |
| asaas_cliente_id  | varchar(255) | ID do cliente no Asaas (unique)      |
| nome              | varchar(255) | Nome do cliente                      |
| email             | varchar(255) | E-mail (nullable)                    |
| cpf_cnpj          | varchar(255) | CPF/CNPJ (nullable)                  |
| telefone          | varchar(255) | Telefone (nullable)                  |
| resposta_original | json         | Resposta completa da API Asaas       |
| created_at        | timestamp    | Data de criação                      |
| updated_at        | timestamp    | Data de atualização                  |

### 9. `pagamentos_asaas`

Pagamentos via Asaas PIX.

| Campo                | Tipo          | Descrição                                 |
|----------------------|---------------|-------------------------------------------|
| id                   | bigint PK     | ID único                                  |
| empresa_id           | bigint FK     | FK para empresas (cascade on delete)      |
| assinatura_id        | bigint FK     | FK para assinaturas (null on delete)      |
| asaas_pagamento_id   | varchar(255)  | ID do pagamento no Asaas (unique)         |
| asaas_cliente_id     | varchar(255)  | ID do cliente no Asaas (nullable)         |
| valor                | decimal(10,2) | Valor cobrado                             |
| data_vencimento      | date          | Data de vencimento (nullable)             |
| tipo_cobranca        | varchar(255)  | 'PIX' (default)                           |
| status               | varchar(255)  | Status do pagamento (default: 'PENDENTE') |
| pix_copia_cola       | text          | Código PIX copia e cola (nullable)        |
| pix_qrcode_base64    | text          | QR Code em base64 (nullable)              |
| resposta_original    | json          | Resposta da API Asaas (nullable)          |
| payload_webhook      | json          | Payloads dos webhooks recebidos           |
| created_at           | timestamp     | Data de criação                           |
| updated_at           | timestamp     | Data de atualização                       |

**Índices:**
- INDEX (`empresa_id`, `status`)

## Regras de Integridade

1. **Isolamento por Empresa**
   - Toda query deve filtrar por `empresa_id`
   - Policies garantem acesso somente aos dados da própria empresa

2. **Cascade on Delete**
   - Deletar empresa apaga todos os dados relacionados
   - Deletar usuário apaga apenas vínculos em `usuarios_empresas`

3. **Soft Delete**
   - Não implementado no MVP
   - Usar campo `ativo` para desativar registros
