# AutoPaymail PHP Skeleton

Minimal PHP 8.1+ project (Composer + PSR-4 + Front Controller).

## Quick Start

```bash
composer install
cp .env.example .env
composer run start
# open http://localhost:8000
```

## Project Structure
- `public/` – web root and `index.php`
- `src/` – application code (namespaced `App\`)
- `config/` – app/db configs
- `routes/` – HTTP routes
- `views/` – templates (optional)
- `tests/` – PHPUnit tests
- `storage/logs/` – log files

## Endpoints
- `GET /` or `/hello` → JSON hello response
```