# Logi Plugin API

An unofficial, read-only REST API for browsing plugins from the [Logi Marketplace](https://marketplace.logi.com).

The marketplace has no public API. This Laravel app reads the same data the marketplace website uses, normalizes it, caches it, and serves it as clean JSON with search, filtering and pagination.

A hosted instance with interactive docs runs at **https://logiplugin.com**.

> **Disclaimer:** This project is not affiliated with, endorsed by, or sponsored by Logitech. "Logi" and "Logitech" are trademarks of Logitech International S.A. The API depends on the marketplace's internal website data and may break if that changes.

## Endpoints

All endpoints are under `/api/v1` and return JSON.

| Method | Path | Description |
| ------ | ---- | ----------- |
| `GET` | `/api/v1/plugins` | List plugins (paginated) |
| `GET` | `/api/v1/plugins/{name}` | Get one plugin with full details (name is case-insensitive) |
| `GET` | `/api/v1/icon-packs` | List icon packs (paginated) |
| `GET` | `/api/v1/icon-packs/{name}` | Get one icon pack with full details, including the `.licons` download URL (name is case-insensitive) |
| `GET` | `/api/v1/profiles` | List profiles, including profiles inside profile groups (paginated) |
| `GET` | `/api/v1/profiles/{name}` | Get one profile with its author and packages (name is case-insensitive) |
| `GET` | `/api/v1/filters` | List the categories, platforms and devices you can filter on |
| `GET` | `/api/v1/openapi.json` | OpenAPI 3.1 spec, for generating clients |

Filter values are case-insensitive, so `platform=macos` and `platform=MacOS` do the same.

### Query parameters for `/plugins`

| Parameter | Description |
| --------- | ----------- |
| `search` | Case-insensitive match on the plugin name or display name |
| `platform` | Only plugins that support this platform |
| `category` | Only plugins in this category |
| `sort` | `name`, `newest` or `downloads` |
| `page` | Page number (default `1`) |
| `per_page` | Results per page (default `25`, max `100`) |

Example:

```bash
curl "https://logiplugin.com/api/v1/plugins?search=spotify&per_page=10"
```

### Query parameters for `/icon-packs`

| Parameter | Description |
| --------- | ----------- |
| `search` | Case-insensitive match on the icon pack name or display name |
| `category` | Only icon packs in this category (e.g. `Creative`, `Productivity`) |
| `sort` | `name` or `newest` |
| `page` | Page number (default `1`) |
| `per_page` | Results per page (default `25`, max `100`) |

### Query parameters for `/profiles`

Same as `/plugins` (`search`, `platform`, `category`, `page`, `per_page`), except that `sort` only takes `name` or `newest`, plus:

| Parameter | Description |
| --------- | ----------- |
| `device` | Only profiles for this device, e.g. `MX Creative Keypad` |

Each profile has a `group` field with the profile group it belongs to (e.g. `photoshop`), or `null` for standalone profiles.

Example:

```bash
curl "https://logiplugin.com/api/v1/icon-packs?category=Productivity"
curl "https://logiplugin.com/api/v1/profiles?category=Creativity&per_page=10"
```

Responses are cached on the server (30 minutes by default) and sent with `Cache-Control: public, max-age=300` plus an `ETag`. If the marketplace is down, the API serves older data for up to 24 hours by default.

Each IP address can make 120 requests per minute. After that the API answers `429` with a `Retry-After` header.

## Running locally

Requirements: PHP 8.4+ and Composer, or Docker.

### With PHP

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

The API does not need a database. If you don't run the MySQL container, set `CACHE_STORE=file` in `.env`.

### With Docker

```bash
cp .env.example .env
docker compose up -d
docker compose exec php-web composer install
docker compose exec php-web php artisan key:generate
docker compose exec php-web php artisan migrate
```

The app is then available at http://localhost:8080.

## Configuration

| Variable | Default | Description |
| -------- | ------- | ----------- |
| `LOGI_MARKETPLACE_BASE_URL` | `https://marketplace.logi.com` | Marketplace to read from |
| `LOGI_MARKETPLACE_BUILD_ID` | *(auto-detected)* | Override the marketplace's Next.js build ID. Leave empty; it is detected automatically and refreshed when it changes. |
| `LOGI_MARKETPLACE_CACHE_TTL` | `1800` | Seconds to cache marketplace responses |
| `LOGI_MARKETPLACE_STALE_TTL` | `86400` | Seconds that old data may be served while the marketplace is failing |
| `API_REQUESTS_PER_MINUTE` | `120` | Requests each IP address can make per minute |
| `CACHE_LIMITER` | *(default cache store)* | Cache store for the rate limiter. The production image sets `apc`, so hashed IP addresses stay in memory. |

## Tests

```bash
php artisan test
```

## Deployment

See [DEPLOY.md](DEPLOY.md) for the production setup (Docker, behind a shared Caddy reverse proxy with automatic HTTPS).

## License

[MIT](LICENSE)
