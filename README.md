# Invoice App

Full-stack invoice module built with Nuxt 4, Laravel 13, PostgreSQL and Docker Compose.

## Project Structure

- `frontend/` - Nuxt 4, Vue 3.5, TailwindCSS 4, vee-validate + zod.
- `backend/` - Laravel REST API with Controller, FormRequest, Service and Repository layers.
- `docker/` - Dockerfiles and nginx config.
- `docker-compose.yml` - nginx, frontend, backend PHP-FPM and PostgreSQL services.

## First Start With Docker

From the project root:

```bash
docker compose config
docker compose build
docker compose up -d
docker compose ps
docker compose logs backend
```

Open:

- Frontend: `http://127.0.0.1/`
- Invoices page: `http://127.0.0.1/invoices`
- API: `http://127.0.0.1/api/invoices`

If `http://localhost` is handled by another local web server, use `http://127.0.0.1`.

The backend container startup is intentionally idempotent:

```bash
php artisan migrate --force && php-fpm
```

It does not run `migrate:fresh`, does not delete data, and does not run large seeders automatically.

## Migrations

Startup runs migrations automatically. To run them manually:

```bash
docker compose exec backend php artisan migrate --force
```

## Seeders

Run the ordinary application seeder:

```bash
docker compose exec backend php artisan db:seed
```

`DatabaseSeeder` is idempotent and creates or updates only the test user `test@example.com`.

Run the invoice seeder explicitly:

```bash
docker compose exec backend php artisan db:seed --class=InvoiceSeeder
```

Create 500000 invoices explicitly:

```bash
docker compose exec -e INVOICE_SEED_COUNT=500000 backend php artisan db:seed --class=InvoiceSeeder
```

`InvoiceSeeder` skips execution when invoices already exist, so repeated Docker restarts do not recreate large datasets.

## Stop And Restart

```bash
docker compose stop
docker compose start
docker compose restart backend
docker compose down
```

`docker compose down` removes containers and the network, but keeps the PostgreSQL named volume unless `-v` is used.

## API

Main endpoints:

- `GET /api/invoices`
- `GET /api/invoices/{id}`
- `POST /api/invoices`
- `PUT /api/invoices/{id}`

List endpoint supports:

- `search`
- `sort`
- `direction`
- `page`
- `per_page`

Example:

```bash
http://127.0.0.1/api/invoices?search=Inc&sort=gross_amount&direction=desc&page=1&per_page=10
```

## pg_trgm Search

The migration enables PostgreSQL `pg_trgm` and creates a GIN trigram index for:

- `number`
- `supplier_name`
- `supplier_tax_id`

The API uses case-insensitive `ILIKE '%term%'` search. `pg_trgm` helps PostgreSQL accelerate partial text matching, including leading-wildcard searches that normal B-tree indexes cannot handle efficiently.

## Optimistic Locking

Invoices have a `lock_version` column.

When the frontend opens an invoice, it receives the current `lock_version`. On update, the frontend sends that value back. The backend updates the invoice only when:

- invoice id matches;
- status is still `pending`;
- `lock_version` still matches the database row.

On successful update, `lock_version` is incremented atomically. If another update already changed the invoice, the API returns `409 Conflict`.

## Load Test

Run the default load test:

```bash
docker compose exec backend php artisan invoices:load-test --users=100 --requests=1000
```

Run it with search, sort and pagination:

```bash
docker compose exec backend php artisan invoices:load-test --users=100 --requests=1000 --search=Inc --sort=gross_amount --direction=desc --page=1 --per_page=10
```

The command runs inside the backend container and targets `http://nginx/api/invoices` by default.

## UX Edge Cases

The frontend handles:

- loading states for list and details pages;
- API error states with retry actions;
- empty invoice lists;
- clickable table rows;
- debounced search;
- sortable columns with active sort state;
- pagination bounds and disabled controls;
- colored status badges for `pending`, `approved`, `rejected`;
- edit form validation via vee-validate + zod;
- disabled edit path for non-pending invoices;
- backend validation errors and `409 Conflict` optimistic locking errors.

## Trade-offs

- Authentication is omitted because the assignment explicitly does not require it.
- The backend calculates `gross_amount`; the frontend only previews the calculated value for UX.
- Docker startup runs migrations but not seeders, so restarts are safe for existing data.
- `InvoiceSeeder` is explicit and idempotent to avoid accidentally generating 500000 rows on every restart.
- The load test is a simple built-in cURL multi command instead of a dedicated external tool, keeping the project self-contained.

## Production Improvements

- Use real secrets management and non-default database credentials.
- Add authentication and authorization.
- Add API resources/versioning for stable response contracts.
- Add queue workers, scheduler containers and health checks.
- Add structured logging and request tracing.
- Add CI for PHP tests, linting, frontend build and Docker build.
- Add zero-downtime migration strategy.
- Add rate limiting and stronger input normalization.
- Tune PostgreSQL indexes after observing production query plans.
