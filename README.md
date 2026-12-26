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

Build the front end once on your own machine with Node.js 24. Pages return an error until this is done:

```bash
npm ci
npm run build
```

- Emails sent by the app: http://localhost:8025 (Mailpit, a local inbox)
- Laravel: http://localhost:8000 (health: `/up`). Set `APP_PORT` and update `APP_URL` in `.env` if the default port is in use.
- MySQL from DataGrip: host `127.0.0.1`, port `3307` (or `DB_FORWARD_PORT`), database, username and password from `.env`.
- MySQL from a container: host `mysql`, port `3306`.

Both ports are bound to the loopback address. The initial MySQL root password is randomly generated; use the non-root application user for normal development.

Run the tests inside the PHP container:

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

## Code quality

GitHub runs these checks on every pull request into `main`. They only report problems:

| Check | Run | Fix |
|---|---|---|
| PHP formatting (Pint) | `composer lint` | `composer lint:fix` |
| PHP static analysis (Larastan) | `composer analyse` | By hand |
| Front-end formatting (Prettier) | `npm run format:check` | `npm run format` |
| Front-end linting (ESLint) | `npm run lint` | `npm run lint:fix` |
| Front-end types (vue-tsc) | `npm run type-check` | By hand |

If PHP isn't installed on your machine, run the Composer commands in the container, for example `docker compose exec app composer lint`.

To check staged files before each commit, enable the Git hook once per clone:

```bash
git config core.hooksPath .githooks
```

## Frontend

The Vue 3 + TypeScript app lives in `resources/js`. Laravel serves it for every page. While working on it, keep this running to see changes live:

```bash
npm run dev
```

Open the Laravel address above, not the Vite one.

## Credits

- The rook in the logo is the `chess-rook` icon from [Font Awesome Free](https://fontawesome.com), recoloured, under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/).
- The eye icons in the password field are from [Lucide](https://lucide.dev), under the [ISC licence](https://lucide.dev/license).
- The chess pieces are by [Cburnett](https://commons.wikimedia.org/wiki/Category:SVG_chess_pieces/Standard_transparent), under a [BSD licence](resources/images/pieces/LICENSE.txt).
- The typeface is [Geist](https://github.com/vercel/geist-font), under the [SIL Open Font License 1.1](resources/fonts/geist/OFL.txt).
