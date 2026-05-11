# Smartly - SaaS de Respostas Rápidas

Sistema completo de gerenciamento de respostas rápidas, templates e assinaturas de e-mail para webmail.

## Componentes

- **Backend:** Laravel 12 + API REST + Sanctum
- **Desktop:** Electron (Node.js)
- **Extensão:** Chrome/Edge Manifest V3
- **Pagamento:** Asaas PIX

## Documentação

1. [Visão Geral](01-visao-geral.md)
2. [Arquitetura](02-arquitetura.md)
3. [Banco de Dados](03-banco-de-dados.md)
4. [Rotas da API](04-rotas-api.md)
5. [Controllers](05-controllers.md)
6. [Services](06-services.md)
7. [Migrations](07-migrations.md)
8. [Extensão Chrome](08-extensao-chrome.md)
9. [Electron](09-electron.md)
10. [Asaas PIX](10-asaas-pix.md)
11. [Regras de Negócio](11-regras-de-negocio.md)
12. [Instalação](12-instalacao.md)
13. [Publicação](13-publicacao.md)
14. [Checklist](14-checklist.md)

## Início Rápido

### Backend

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

### Electron

```bash
npm install
npm run electron:dev
```

### Extensão

1. Abrir `chrome://extensions/`
2. Ativar "Modo desenvolvedor"
3. Carregar pasta `extensao/`

## Estrutura do Projeto

```
/
├── app/              # Laravel backend
├── database/         # Migrations e seeders
├── routes/           # Rotas da API
├── electron/         # App desktop
├── extensao/         # Extensão Chrome
├── docs/             # Documentação
└── resources/        # Views e assets
```

## Tecnologias

- PHP 8.2+
- Laravel 12
- MySQL 8
- Node.js 18+
- Electron 33
- Chrome Extension Manifest V3
- Laravel Sanctum
- Asaas PIX API

## Licença

MIT
