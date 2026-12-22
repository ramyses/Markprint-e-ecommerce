# MarkPrint Design — Ecommerce Laravel (MVP Fase 1)

Loja de papelaria personalizável (canecas, caixas, sacolas, topos e arte sob encomenda).

## Stack

- Laravel + Blade + Livewire
- Filament (`/admin`)
- Vite + Tailwind
- Docker Compose (MySQL/Redis/Nginx) para VPS/Coolify
- SQLite no desenvolvimento local sem Docker

## Subir local (sem Docker)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

- Loja: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin

### Contas seed

| Perfil  | E-mail                   | Senha      |
|---------|--------------------------|------------|
| Admin   | admin@markprint.local    | password   |
| Cliente | cliente@markprint.local  | password   |

## Docker

```bash
docker compose up -d --build
```

Ajuste o `.env` para MySQL (`DB_HOST=mysql`, etc.) e rode migrate/seed no container `app`.

## Fase 1 (atual)

- Catálogo + personalização (opções, texto, upload)
- Carrinho + checkout **simulado**
- Pedidos com status de produção
- Briefing de arte sob encomenda
- Admin Filament

## Próximas fases

- Fase 2: Mercado Pago + frete
- Fase 3: deploy Coolify na VPS
