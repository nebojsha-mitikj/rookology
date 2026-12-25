# Rookology

A free, open-source chess learning platform featuring interactive training, structured courses, daily goals, and leaderboards. Built with Laravel and Vue 3 as a modern rebuild of labchess.

## Local development with Docker

The development environment uses PHP 8.5 and MySQL 8.4. Docker Engine with the Docker Compose v2 plugin is required. The PHP image is development-only; do not expose the Artisan development server publicly.

From the repository root, create a local environment file only if you do not already have one:

```bash
cp -n .env.example .env
```

If you already had an environment file, keep its existing application key and set the database values to match the **Docker Compose development database** section in `.env.example`. In particular, Laravel uses `DB_HOST=mysql` and `DB_PORT=3306` inside the Compose network. Use a development-only database password; never use production credentials.

On Linux, export your local user/group IDs before building (so generated files are owned by you):

```bash
export APP_UID="$(id -u)" APP_GID="$(id -g)"
docker compose build app
docker compose run --rm --no-deps app composer install --no-interaction --prefer-dist
```

If `APP_KEY` is empty on your first setup, generate one:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

Start MySQL, wait for its health check, apply all pending migrations, and start the application:

```bash
docker compose up -d --wait mysql
docker compose run --rm app php artisan migrate
docker compose up -d --wait
```

- Laravel: http://localhost:8000 (health: `/up`). Set `APP_PORT` and update `APP_URL` in `.env` if the default port is in use.
- MySQL from DataGrip: host `127.0.0.1`, port `3307` (or `DB_FORWARD_PORT`), database, username and password from `.env`.
- MySQL from a container: host `mysql`, port `3306`.

Both ports are bound to the loopback address. The initial MySQL root password is randomly generated; use the non-root application user for normal development.

Run the Pest tests inside the PHP container:

```bash
docker compose run --rm app composer test
```

Tests run on MySQL in their own `rookology_testing` database, because they wipe the database they use. It is created when the MySQL volume is first created. If your volume is older, recreate it. **This deletes your local database:**

```bash
docker compose down -v
docker compose up -d --wait
docker compose exec app php artisan migrate
```

The Docker verification workflow also runs the migrations, checks the HTTP health endpoint and confirms that the migration history survives container recreation.

MySQL data is stored in the named `mysql-data` volume. To stop the environment without losing data:

```bash
docker compose down
```

Do not remove the volume unless you intentionally want to discard its database data. MySQL's initialization environment variables apply on first initialization; changing them afterward does not automatically change an existing user's password or database.

Frontend bundling and Vue SPA configuration will be added in the next phase. For now, Node.js/npm can be used from the host as needed.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
