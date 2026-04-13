**Project Overview**
- **Type**: Laravel 12 application (see `composer.json`). PHP ^8.2. 
- **Build tools**: Vite for frontend (`package.json`, `vite.config.js`), `npm run dev` / `npm run build`.
- **Runtime**: Typical Laravel stack — `php artisan` entrypoints, routes in `routes/web.php` and Blade views in `resources/views`.

**Quick workflows**
- **Project setup**: run `composer run setup` (installs PHP deps, copies `.env`, runs migrations, builds assets).
- **Local dev**: `composer run dev` — this runs `php artisan serve`, queue listener, `pail`, and `npm run dev` concurrently.
- **Build assets**: `npm run build`.
- **Run tests**: `composer test` (this runs `@php artisan config:clear` then `@php artisan test`). Tests run using an in-memory SQLite connection (see `phpunit.xml`).

**Key files & patterns to inspect**
- `app/Models/User.php` — uses `HasFactory` and defines model casting via a `protected function casts(): array` rather than a `$casts` property. When modifying cast logic, prefer the existing `casts()` method pattern.
- `routes/web.php` — simple route definitions; many routes may be closure-based rather than controller-based.
- `resources/views/*.blade.php` — Blade templates; `form.blade.php` exists for simple form examples.
- `database/migrations/` — mixture of timestamped and non-timestamped migration filenames (e.g., `create_Order_table.php`, `order_item_table.php`). Be careful when referencing migrations by filename.
- `database/factories/` and `database/seeders/` — factories and seeders follow PSR-4 mapping in `composer.json`.

**Project-specific conventions and gotchas**
- Casts implementation: models may implement `protected function casts(): array` instead of declaring a `protected $casts` property. Search for `function casts()` when altering serialization or hashing behavior.
- Tests: `phpunit.xml` forces `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` for test runs. Use the `composer test` script which clears config first; running PHPUnit directly should be done with the same environment variables.
- Dev script: `composer run dev` launches several background processes via `concurrently` (server, queue listener, pail, vite). When adding or changing long-running services, ensure they behave under `concurrently` (graceful shutdowns, timeouts).
- Styling & linting: repo includes `laravel/pint` in dev dependencies — prefer using Pint for PHP formatting when adding code.

**Integration points & external dependencies**
- Frontend: Vite + `laravel-vite-plugin`; change `resources/js` and rebuild with `npm run build`.
- Background jobs: queue is used in dev (`php artisan queue:listen` in `composer dev`) and tests set `QUEUE_CONNECTION=sync`.
- Dev tooling: `laravel/pail` and `pail` are used in dev scripts — treat as a local log/monitoring helper.

**How to make safe edits**
- When adding fields to models, update `app/Models/*` and the corresponding migration in `database/migrations/`, and update any factory in `database/factories/`.
- Running full setup (local):

```
composer run setup
npm run dev
```

**Where to look when things break**
- App boot/providers: `app/Providers/AppServiceProvider.php` (currently minimal).
- Routes & views: `routes/web.php`, `resources/views/` for rendering issues.
- Tests & CI: `phpunit.xml`, `tests/`.

**Examples to reference when coding**
- Model cast pattern: `app/Models/User.php` (see `casts()` implementation).
- Frontend entry: `resources/js/app.js` and `vite.config.js`.
- Composer scripts: `composer.json` (notably `setup`, `dev`, `test`).

If anything here is unclear or you want more detail (examples for controllers, common migrations to reuse, or preferred commit/test workflow), tell me which area and I will expand or adjust these instructions.
