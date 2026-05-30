# The Aulab Post

News/blog platform in Italian. Laravel 13 + Bootstrap 5 + Tailwind CSS v4.

## Stack (verified from manifests)

| Package | Version |
|---|---|
| PHP | ^8.3 |
| laravel/framework | ^13.8 |
| laravel/fortify | ^1.37 |
| laravel/boost | ^2.2 |
| laravel/pao | ^1.0.6 |
| laravel/pail | ^1.2.5 |
| laravel/pint | ^1.27 |
| phpunit/phpunit | ^12.5.12 |
| tailwindcss | ^4.0.0 |
| bootstrap | ^5.3.8 |
| bootstrap-icons | ^1.13.1 |
| vite | ^8.0.0 |
| laravel-vite-plugin | ^3.1 |

## Dev commands

| Command | What it does |
|---|---|
| `composer run dev` | Starts `php artisan serve` + `queue:listen` + `npm run dev` concurrently |
| `composer run test` | `config:clear` then `php artisan test` |
| `composer run setup` | Full fresh setup (composer install, .env, key:generate, migrate, npm install, npm build) |
| `vendor/bin/pint --dirty --format agent` | Format PHP files (run before finalizing) |
| `php artisan test --compact` | Run all tests |
| `php artisan test --compact --filter=<testName>` | Run a single test |
| `php artisan test --compact tests/Feature/<file>.php` | Run a test file |
| `npm run build` | Build frontend (fixes Vite manifest errors) |
| `npm run dev` | Vite HMR dev server |

## Architecture

- **Web routes only** (`routes/web.php`). Fortify handles auth routes automatically.
- **Models**: `Article` (belongsTo User, Category), `Category` (hasMany Article), `User` (hasMany Article)
- **User roles**: boolean columns `is_admin`, `is_revisor`, `is_writer` on `users` table
- **Article images**: stored at `public/images` via `$request->file('image')->store('images', 'public')`
- **Categories** (seeded in migration): Politica, Economia, Food & Drink, Sport, Intrattenimento, Tech
- **Admin user** (created in migration): `admin@theaulabpost.it` / `12345678`
- **Auth**: Laravel Fortify with registration, 2FA, passkeys, profile/password updates. Actions live in `app/Actions/Fortify/`.
- **DB**: MySQL in dev, SQLite in-memory for tests (configured in `phpunit.xml`)

## Frontend

- Bootstrap 5 + Bootstrap Icons (imported via JS/CSS)
- Tailwind CSS v4 via Vite plugin (no config file; `@theme` directive in `resources/css/app.css`)
- Font: Instrument Sans via bunny CDN (configured in `vite.config.js`)
- Blade components: `layout`, `navbar`, `footer`

## Testing

- PHPUnit only (no Pest). Create tests with `php artisan make:test --phpunit`.
- In-memory SQLite (see `phpunit.xml` for full env config)
- `UserFactory` exists (default password: `password`). No `ArticleFactory` or `CategoryFactory` yet.
- Default test user: `test@example.com` (seeded by `DatabaseSeeder`)

## Style conventions

- PHP: curly braces always, typed properties, `#[Fillable]` attributes, constructor promotion
- Faker: prefer `fake()` helper over `$this->faker`
- UI language: Italian (views, flash messages, seed data)
- Named routes with `route()` for URL generation
