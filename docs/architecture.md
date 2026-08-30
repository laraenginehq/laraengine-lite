# Architecture

LaraEngine Lite is a small Laravel 13 application, not a package. You clone it and
build your product inside it. This document is the map: what ships, where it lives,
and why.

## What ships

| Area | Files | Notes |
|---|---|---|
| Auth | `app/Http/Controllers/Auth/*`, `routes/web.php` | `laravel/ui` Bootstrap scaffolding, restyled. Registration, login, email verification (enforced), password reset, password confirm. |
| Account activation | `app/Http/Middleware/EnsureUserIsActive.php`, `app/Models/User.php`, `database/migrations/2026_04_09_204500_add_user_activation_columns.php` | An `is_active` flag that logs a user out mid-session, not just at the login door. |
| Spam-resistant signup | `resources/views/auth/register.blade.php`, `app/Http/Controllers/Auth/PartialSignupController.php`, `app/Models/PartialSignup.php`, `database/migrations/2026_07_30_193940_create_partial_signups_table.php` | Honeypot fields plus a "capture the lead before submit" pattern. |
| System heartbeats | `app/Providers/AppServiceProvider.php`, `routes/console.php`, `app/Support/SystemHeartbeat.php` | The queue worker and scheduler each write a "last seen" cache key; `SystemHeartbeat` reads them back. |
| Security headers | `app/Http/Middleware/AddSecurityHeaders.php` | Sensible defaults on every response, HSTS on HTTPS. |
| Branding | `config/laraengine.php` | Display name and public domain in one config file. |
| Authenticated area | `app/Http/Controllers/AccountController.php`, `resources/views/dashboard.blade.php` | A real dashboard that renders the above and offers self-service deactivation. |
| UI shell | `resources/views/layouts/app.blade.php`, `resources/sass/*` | Custom Bootstrap 5 (Sass) nav/footer/card system with SEO slots. |

Everything else is a stock Laravel 13 skeleton.

## Request lifecycle

`bootstrap/app.php` wires the middleware:

- **Global:** `AddSecurityHeaders` is appended to the web + api stack, so every
  response carries the headers.
- **Alias:** `user.active` → `EnsureUserIsActive`.
- **Route group** (`routes/web.php`): the authenticated area runs behind
  `['auth', 'user.active', 'verified']`. Order matters — `auth` establishes the
  user, `user.active` can then terminate a deactivated session before `verified`
  or the controller ever run.

Public routes: `/` (landing) and `POST /partial-signups` are open. `Auth::routes(['verify' => true])`
registers the login/register/verification/password routes.

## The patterns, in detail

### 1. Account activation

`users` gains `is_active` (boolean, default true) and `deactivated_at` (nullable timestamp).

Three things enforce it, so a deactivation takes effect everywhere:

- **`LoginController::credentials()`** adds `'is_active' => true` to the credential
  array, so `Auth::attempt()` simply won't match a deactivated row.
- **`EnsureUserIsActive`** runs on every authenticated request: if the session
  user is inactive it logs them out, invalidates the session, and bounces to
  login with a message. This closes the gap between "was logged in" and
  "just got deactivated."
- **`AccountController::deactivate()`** is the self-service trigger: it sets the
  flag, stamps `deactivated_at`, and signs the user out. Reactivation is
  deliberately not self-service — flip `is_active` back from an admin tool or
  `php artisan tinker`.

### 2. Honeypot + partial-signup capture

The registration form (`resources/views/auth/register.blade.php`) carries two
hidden fields a human never sees — `company_website` (must stay empty) and
`marketing_opt_in` (must stay `0`). `RegisterController::validator()` rejects the
request if a bot fills either (`max:0` / `in:0`).

Separately, a few lines of inline JS fire once on the email field's `blur`: if the
visitor has typed a name and a syntactically valid email, it `POST`s them to
`/partial-signups`. `PartialSignupController` validates (same honeypot check),
then `updateOrCreate`s a `partial_signups` row keyed by email — so you have the
lead even if they abandon the form. When that person later completes
registration, `RegisterController::registered()` stamps `converted_at` on the row.

`partial_signups`: `name`, `email` (unique), `signup_source`, `ip_address`,
`converted_at`, timestamps.

### 3. System heartbeats

Writing a "still alive" signal is only useful if something reads it. Both halves ship:

- **Write (queue):** `AppServiceProvider::boot()` hooks `Queue::looping`,
  `before`, `after`, and `failing` to refresh `queue-worker:last-seen-at`
  (1-hour TTL) whenever the worker does anything.
- **Write (scheduler):** `routes/console.php` schedules `scheduler-heartbeat`
  every five minutes to refresh `scheduler:last-seen-at` (1-day TTL).
- **Read:** `App\Support\SystemHeartbeat` is a small readonly value object.
  `SystemHeartbeat::queueWorker()` / `::scheduler()` load the key and report
  `status()` — `healthy`, `stale` (older than the threshold: 120s for the
  worker, 900s for the scheduler), or `unknown` (never written). It swallows a
  malformed cache value rather than throwing.

The dashboard renders both. A production deployment would also expose them from a
`/health` endpoint or a monitoring probe.

### 4. Security headers

`AddSecurityHeaders` sets `X-Content-Type-Options`, `X-Frame-Options`,
`Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`,
`Cross-Origin-Resource-Policy` on every response, and
`Strict-Transport-Security` when the request is HTTPS. There is intentionally no
`Content-Security-Policy` — a useful CSP is app-specific; see
[customization.md](customization.md).

### 5. Config-driven branding

`config/laraengine.php` exposes:

- `app_name` — `env('LARAENGINE_APP_NAME')` falling back to `APP_NAME`. Used in
  every page title, the nav brand, meta tags, and the welcome copy.
- `domain` — `env('LARAENGINE_DOMAIN')`, the bare public hostname. Rendered in
  the footer today; a single place to read from as you add canonical URLs,
  sitemaps, or email templates.

Rebranding is those two env vars plus rewriting the marketing copy in
`resources/views/welcome.blade.php`.

## Data model

```
users
  id, name, email (unique), email_verified_at, password, remember_token
  is_active (bool, default true)      -- added by Lite
  deactivated_at (timestamp, null)    -- added by Lite
  timestamps

partial_signups                       -- added by Lite
  id, name, email (unique), signup_source, ip_address, converted_at, timestamps
```

## Quality tooling

- **Tests:** Pest 4 (`vendor/bin/pest`). 30 tests covering registration, the
  honeypot, partial-signup capture and conversion, email verification, password
  reset (including single-use tokens), account deactivation (admin-set and
  self-service), the security headers, branding config, the landing page's SEO
  markup, and the `SystemHeartbeat` reader. Older suites are plain PHPUnit
  classes; new ones are Pest functions — both run in one pass via `tests/Pest.php`.
- **Static analysis:** PHPStan level 8 via Larastan (`vendor/bin/phpstan analyse`),
  zero errors, `declare(strict_types=1)` throughout `app/`.
- **Style:** Laravel Pint (`vendor/bin/pint --test`).

## What is deliberately not here

RBAC, billing, an admin panel, a scoring/membership workflow, and a
scraper/discovery pipeline are the [LaraEngine](https://laraengine.dev) paid kit.
Lite is auth, the UI shell, and the patterns above — a foundation, not a
stripped-down demo.
