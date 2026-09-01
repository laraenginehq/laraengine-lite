# Conventions

The one obvious way to do things in this codebase. Following these keeps
agent-generated and hand-written code coherent, and keeps PHPStan level 8 and
Pint green. `AGENTS.md` has the short version; this is the full reference.

## PHP

- **`declare(strict_types=1);` is the first line of every PHP file.** Currently
  100% of `app/`. Never omit it.
- **Type everything** — parameters, return types, typed properties. PHPDoc only
  where the native type isn't specific enough (array shapes, generics).
- Prefer early returns. Use constructor property promotion for dependencies.

## Where code goes

| Kind of code | Location | Rule |
|---|---|---|
| HTTP entry point | `app/Http/Controllers` | **Thin.** Validate, do the one thing, return a response/view. |
| A non-trivial operation | a small dedicated class under `app/` | If you're adding several, introduce an `app/Services/` namespace and note it in `AGENTS.md`. Don't scatter logic across controllers. |
| Stateless helper / calculation | `app/Support` | No side effects. `SystemHeartbeat` is the model to follow. |
| Middleware | `app/Http/Middleware` | Register the alias in `bootstrap/app.php`. |
| Eloquent model | `app/Models` | Relations, casts, scopes. No business logic. |
| Scheduled task | `routes/console.php` | Keep it small. |
| Config | `config/` (branding in `config/laraengine.php`) | Read with `config()`, **never `env()` outside a config file** (breaks under `config:cache`). |

## Validation

Inline via `$request->validate([...])` or a `Validator`, matching the existing
auth controllers. A `FormRequest` is fine for genuinely complex or reused rules.

## Frontend

- Blade in `resources/views`, Bootstrap 5 with a Sass source, bundled by Vite.
  **No Livewire, no Inertia, no SPA framework.**
- Compute in the controller; keep views logic-light.

## Auth & the authenticated area

- Auth is `laravel/ui` Bootstrap scaffolding, restyled. Keep that style.
- The authenticated area runs behind `['auth', 'user.active', 'verified']` in
  `routes/web.php`. Put new signed-in routes inside that group.
- `EnsureUserIsActive` logs out a deactivated user mid-session — don't bypass it.

## Queues & scheduling

- Database queue driver. No Redis, no Horizon.
- The queue-worker heartbeat (written in `AppServiceProvider`) and the scheduler
  heartbeat (`routes/console.php`) are read back by `App\Support\SystemHeartbeat`.
  Keep that write/read pair intact if you rely on it.

## Tests

- Pest, in `tests/Feature` and `tests/Unit` (run via `tests/Pest.php`). Newer
  tests are Pest functions; a couple of older PHPUnit classes coexist.
- **New behaviour and every bug fix gets a test.** Match the nearest existing
  test's structure and helpers. Use factories for setup.
- `vendor/bin/pest` must be green before a change is done.

## Static analysis & style

- `vendor/bin/phpstan analyse` — **level 8, zero errors.** Fix the code; don't
  edit `phpstan.neon`, don't add `@phpstan-ignore` or baseline entries.
- `vendor/bin/pint --test` — must pass. `vendor/bin/pint` autofixes.

## Database

- Migrations are reversible.
- Give long composite index/unique names an explicit short name (MySQL's 64-char limit).

## Stop and ask before

- Adding Livewire, Inertia, an SPA, Redis, or Horizon.
- Changing the auth or activation flow.
- Weakening PHPStan or Pint configuration.
- Introducing a new top-level `app/` namespace or architectural layer — follow
  what's here or propose the change explicitly.
