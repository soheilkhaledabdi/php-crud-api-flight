# PHP CRUD API with Flight Framework

A modernized, production-oriented REST API built with [Flight PHP](https://docs.flightphp.com/).

## Features

- Flight PHP v3 with versioned routes under `/api/v1`
- JWT authentication (`POST /api/v1/auth/login`)
- User CRUD with pagination, search, and partial `PATCH` updates
- Repository layer, domain exceptions, and consistent JSON responses
- CORS, request IDs, rate limiting, and Monolog logging
- Phinx migrations + seeders
- Docker Compose (`app`, `mysql`, `adminer`)
- OpenAPI docs at `/docs`
- Pest tests, PHPStan, and PHP-CS-Fixer

## Quick start with Docker

```bash
cp .env.example .env
docker compose up --build -d
```

Services:

| Service | URL |
|---------|-----|
| API | http://localhost:8000 |
| Health | http://localhost:8000/health |
| Docs | http://localhost:8000/docs |
| Adminer (optional) | `docker compose --profile tools up -d adminer` → http://localhost:8080 |
| MySQL (host) | `localhost:3307` |

Default seeded admin:

- email: `admin@example.com`
- password: `password`

## Local setup (without Docker)

Requirements: PHP 8.2+, Composer, MySQL/MariaDB

```bash
cp .env.example .env
composer install
vendor/bin/phinx migrate
vendor/bin/phinx seed:run
composer serve
```

## API overview

Authenticate first:

```bash
curl -s -X POST http://localhost:8000/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"admin@example.com","password":"password"}'
```

Use the returned Bearer token:

```bash
TOKEN=... # from login response

curl -s http://localhost:8000/api/v1/users?page=1&per_page=10&search=ada \
  -H "Authorization: Bearer $TOKEN"

curl -s -X POST http://localhost:8000/api/v1/users \
  -H "Authorization: Bearer $TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"name":"Ada Lovelace","email":"ada@example.com","password":"secret123"}'

curl -s -X PATCH http://localhost:8000/api/v1/users/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"name":"Ada"}'
```

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/health` | no | Health check |
| GET | `/docs` | no | Swagger UI |
| GET | `/api/v1` | no | API root |
| POST | `/api/v1/auth/login` | no | Login / JWT |
| GET | `/api/v1/users` | yes | List users |
| GET | `/api/v1/users/{id}` | yes | Show user |
| POST | `/api/v1/users` | yes | Create user |
| PUT | `/api/v1/users/{id}` | yes | Replace user |
| PATCH | `/api/v1/users/{id}` | yes | Partial update |
| DELETE | `/api/v1/users/{id}` | yes | Delete user |

Response shape:

```json
{
  "data": {},
  "status": true,
  "message": "...",
  "meta": {}
}
```

## Quality tooling

```bash
composer test
composer analyse
composer fix
```

Configure a dedicated test database (`DB_TEST_NAME=flight_api_test`) before running tests.

## Project layout

```
app/
  Actions/          Use-case classes
  Controllers/      HTTP layer
  Exceptions/       Domain/HTTP exceptions
  Middleware/       Auth, CORS, rate limit, request id
  Models/           Entities/DTOs
  Repositories/     Persistence
  Services/         JWT, logger, rate limiter
database/
  migrations/
  seeds/
docs/openapi.yaml
public/index.php
routes/api.php
```

## License

MIT
