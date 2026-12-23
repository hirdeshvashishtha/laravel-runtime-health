# Laravel Runtime Health

Liveness and readiness HTTP endpoints for Laravel 12 container deployments. Liveness checks the application response. Readiness optionally queries the configured database and reads the configured cache.

## Install

Requires PHP 8.2+ and Laravel 12. In your Laravel application, if the package is not on Packagist

```bash
composer config repositories.runtime-health vcs https://github.com/hirdeshvashishtha/laravel-runtime-health
composer require hirdeshvashishtha/laravel-runtime-health:dev-main
php artisan vendor:publish --tag=runtime-health-config
```

The provider is auto-discovered. Visit `/health/live` and `/health/ready`. Readiness returns 503 when a configured check throws. Responses omit connection details.

## Configuration

Edit `config/runtime-health.php` to change the route prefix or disable the database/cache checks. Environment flags are `RUNTIME_HEALTH_DATABASE`, `RUNTIME_HEALTH_CACHE` and `RUNTIME_HEALTH_PREFIX`.

Restrict access at your ingress if needed. Configure connection timeouts in your application. A cache read can succeed on a miss and does not verify writes. These endpoints do not check queues or downstream services. Use separate liveness and readiness probes. Review a tagged release before production use.

## Development

```bash
composer install
composer test
```

Tests use SQLite and the array cache. CI checks PHP 8.2–8.4.

## License

MIT
