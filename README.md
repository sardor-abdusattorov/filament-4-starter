# Filament 4 Starter

An admin panel to start a new site from, running in Docker. Laravel 12 and Filament 4 with users, roles, site texts, settings and an activity log already in place, in English, Russian and Uzbek.

For Laravel 13 and Filament 5 there is [filament-5-starter](https://github.com/sardor-abdusattorov/filament-5-starter).

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/sardor-abdusattorov/filament-4-starter/main/.github/images/activity-log-dark.png">
  <img alt="Activity log page with statistics and charts" src="https://raw.githubusercontent.com/sardor-abdusattorov/filament-4-starter/main/.github/images/activity-log-light.png">
</picture>

## What is inside

- **Users and roles.** Permissions for every page and resource through [Filament Shield](https://github.com/bezhanSalleh/filament-shield), a profile page with avatar, password and browser sessions.
- **Activity log.** Its own page with five widgets, ready-made tabs, filters and a before/after view of every change.
- **Site translations.** Texts for the public site, edited in three languages side by side.
- **Site settings.** Phone numbers, links and other single values, plus a page for SEO and analytics counters.
- **Public pages with a language in the address** (`/en`, `/ru`, `/uz`) and a layout with SEO tags filled from the settings.
- **Docker.** PHP 8.4, nginx, MariaDB, Redis, a queue worker, the scheduler, phpMyAdmin and Mailpit.

## Requirements

- Docker with Docker Compose
- Node.js 20.19+ or 22.12+ on your machine, for Vite

## Installation

```bash
git clone https://github.com/sardor-abdusattorov/filament-4-starter.git my-site
cd my-site
cp .env.example .env
```

Set the database passwords and the first administrator in `.env`:

```dotenv
DB_PASSWORD=secret
DB_ROOT_PASSWORD=secret

ADMIN_EMAIL=you@example.com
ADMIN_PASSWORD=
```

If `ADMIN_PASSWORD` is empty, a random password is created and printed in the console.

```bash
make install    # Linux and macOS
install.bat     # Windows
```

| Service | Address |
| --- | --- |
| Site | http://localhost |
| Admin panel | http://localhost/admin |
| phpMyAdmin | http://localhost:8080 |
| Mailpit | http://localhost:8025 |

While developing, `make dev` (`dev.bat` on Windows) starts the containers and Vite.

> [!WARNING]
> `make install` and `project:init` drop every table in the database. Run them on a new project only.

### Without Docker

You need PHP 8.3 or newer with the `redis` extension, Composer, Redis and MySQL or MariaDB. In `.env` set `APP_URL=http://localhost:8000`, `DB_HOST=127.0.0.1` and `REDIS_HOST=127.0.0.1`, then:

```bash
composer install
npm ci
npm run build
php artisan key:generate
php artisan storage:link
php artisan project:init
php artisan serve
```

## Commands

| Command | What it does |
| --- | --- |
| `make up`, `make down` | Starts and stops the containers. |
| `make shell` | Opens a shell in the PHP container. |
| `make test` | Runs the tests on an in-memory SQLite database. |
| `php artisan project:init` | Recreates the tables, generates permissions and creates the administrator. Does not touch the tables when `APP_ENV=production`. |
| `php artisan project:update` | Runs new migrations and adds permissions for new resources. In production it only migrates. |
| `php artisan project:cache` | Clears and rebuilds all caches. |

With Docker, run the artisan commands through `docker compose exec app`.

On a server, install with `APP_ENV=local` first. Then set `APP_ENV=production` and `APP_DEBUG=false` in `.env` and run `project:cache`.

## Texts and settings on the site

Everything editors change in the panel is available through helpers. Values are cached, and the cache is cleared when a record is saved.

```blade
{{ translator('header', 'menu_about') }}
{{ site_setting('phone') }}
{{ settings('seo.title.en') }}
```

`translator()` takes the category and the key, returns the text in the current language and falls back to the key when there is no such text.

## Activity log

The log is built on [mradder/filament-logger](https://github.com/MrAdder/filament-logger). It records changes made in the panel, sign-ins, failed sign-ins and sent notifications. The page is in `app/Filament/Resources/Activities`, the texts are in `lang/vendor/filament-logger`.

To log a model that is changed outside the panel, add it to `config/filament-logger.php`:

```php
'models' => [
    'register' => [
        App\Models\Order::class,
    ],
],
```

Access is controlled by the `ViewAny:Activity` and `View:Activity` permissions. `ViewSensitiveData:Activity` adds search by the old and new values.

## Adding a language

1. Copy `lang/en`, the `en` folders inside `lang/vendor` and `lang/ru.json`, then translate the copies.
2. Add the language to `configureLanguageSwitch()` and `configureTranslatableTabs()` in `app/Providers/AppServiceProvider.php`.
3. Add it to `supportedLocales` in `config/laravellocalization.php` for the public pages.

## License

MIT, see [LICENSE.md](LICENSE.md).
