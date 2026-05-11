# 01 - Visão Geral do Projeto

## Objetivo do Projeto

Desenvolver um **SaaS de Respostas Rápidas** para gerenciamento de templates, assinaturas de e-mail e planos de assinatura, com integração ao **Asaas PIX**.

## Público-Alvo

- Empresas que precisam padronizar respostas de e-mail
- Equipes de atendimento e suporte
- Profissionais que enviam muitos e-mails repetitivos
- Empresas que precisam gerenciar múltiplos usuários com templates compartilhados

## Problema Resolvido

O sistema resolve o problema de:
- **Perda de tempo** digitando as mesmas respostas repetidamente
- **Falta de padronização** nas comunicações por e-mail
- **Dificuldade em gerenciar** assinaturas de e-mail da equipe
- **Compartilhamento de templates** entre membros da equipe

## Componentes do Sistema

### 1. Backend Laravel
- API REST completa
- Autenticação via Laravel Sanctum
- Gerenciamento multiempresa
- Integração com Asaas PIX
- Webhook para ativação automática de assinaturas

### 2. Aplicativo Desktop (Electron)
- Interface para gerenciar respostas rápidas
- Gerenciamento de assinaturas de e-mail
- Ficam no tray do Windows
- Sincronização com a API
- Controle de instância única

### 3. Extensão Chrome/Edge
- Manifest V3
- Botão flutuante no webmail
- Atalhos de teclado (/atalho + TAB)
- Substituição automática de variáveis
- Detecção automática do provedor de webmail

## Resumo do Fluxo

1. Cliente instala o aplicativo desktop
2. Faz login pelo app desktop
3. App fica ativo no tray do Windows
4. Instala a extensão no navegador (Chrome/Edge)
5. Abre o webmail (Gmail, Outlook, etc)
6. Digita o atalho da resposta (ex: /boleto) e pressiona TAB
7. Template é inserido com variáveis substituídas automaticamente
8. Usuário pode gerenciar templates pelo app desktop
9. Planos são cobrados via PIX através do Asaas
10. Assinatura é ativada automaticamente após pagamento

## Diferenciais

- ✅ Multiempresa com isolamento completo de dados
- ✅ Planos flexíveis com limites configuráveis
- ✅ Pagamento automático via PIX (Asaas)
- ✅ Atalhos de teclado para agilidade máxima
- ✅ Variáveis dinâmicas (nome, data, e-mail, etc)
- ✅ Templates compartilhados entre equipe
- ✅ App desktop sempre disponível no tray
- ✅ Extensão leve e não intrusiva
