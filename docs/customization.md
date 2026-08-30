# Customization

How to make Lite your own. Each section is independent — do the ones you need.

## Rebrand

1. Set the two branding vars in `.env`:

   ```dotenv
   LARAENGINE_APP_NAME="Acme Prospecting"
   LARAENGINE_DOMAIN=acme.example
   ```

   `LARAENGINE_APP_NAME` falls back to `APP_NAME`, so you can also just set
   `APP_NAME` and leave it blank. Both feed `config/laraengine.php`, which every
   view reads via `config('laraengine.app_name')` / `config('laraengine.domain')`.

2. Rewrite the marketing copy in `resources/views/welcome.blade.php` — the hero,
   the feature cards, the FAQ, and the JSON-LD `description`. This file is meant
   to be replaced, not tweaked.

3. Restyle: colours and tokens live at the top of `resources/sass/app.scss`
   (`$accent`, `$ink`, `$accent-warm`, …) and `resources/sass/_variables.scss`.
   Run `npm run dev` while you work.

## Build your authenticated area

The whole app behind login is `AccountController` + `resources/views/dashboard.blade.php`,
mounted in `routes/web.php`:

```php
Route::middleware(['auth', 'user.active', 'verified'])->group(function (): void {
    Route::get('/dashboard', [AccountController::class, 'show'])->name('dashboard');
    Route::post('/account/deactivate', [AccountController::class, 'deactivate'])->name('account.deactivate');
});
```

Add your routes to that group so they inherit the auth + active + verified stack.
Replace the body of `dashboard.blade.php` with your real screen; keep
`@extends('layouts.app')` for the shell, nav, and flash-message handling.

Users land on `/home` after login/verification/reset; `HomeController` just
redirects that to `dashboard`. Change `HomeController` (or the `$redirectTo`
properties on the auth controllers) to point somewhere else.

## The partial-signup capture

**Keep it:** nothing else needed. Rows accumulate in `partial_signups`; query
`whereNull('converted_at')` for people who bailed. Wire an export or a nightly
digest as you like.

**Change what counts as a lead:** the trigger is the inline script at the bottom
of `resources/views/auth/register.blade.php` (fires on email `blur`). Move it to
`input` with a debounce, or gate it behind a consent checkbox.

**Remove it entirely:** delete `PartialSignupController`, the `partial-signups`
route, the `PartialSignup` model + factory + migration, the `registered()` body
in `RegisterController`, and the `<script>` block in `register.blade.php`. The
honeypot fields are separate — leave them.

## Security headers and CSP

`app/Http/Middleware/AddSecurityHeaders.php` sets the safe, universal headers.
It does **not** set `Content-Security-Policy`, because a good CSP depends on what
you load. When you know your asset origins, add it there:

```php
$response->headers->set(
    'Content-Security-Policy',
    "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; font-src 'self' https://fonts.bunny.net"
);
```

The default SCSS pulls a webfont from `fonts.bunny.net` — either allow that
origin or self-host the font (`resources/sass/app.scss`, first `@import`).

## Use the heartbeats for real

`App\Support\SystemHeartbeat` already gives you `status()` (`healthy` / `stale` /
`unknown`). Expose it:

```php
Route::get('/health', function () {
    $checks = [SystemHeartbeat::queueWorker(), SystemHeartbeat::scheduler()];
    $ok = collect($checks)->every(fn ($c) => $c->status() === 'healthy');

    return response()->json([
        'status' => $ok ? 'ok' : 'degraded',
        'checks' => collect($checks)->map(fn ($c) => [$c->label => $c->status()]),
    ], $ok ? 200 : 503);
});
```

Point an uptime monitor at it, or scrape it into your metrics. Tune the stale
thresholds in `SystemHeartbeat::queueWorker()` / `::scheduler()` to match how
often your worker and scheduler actually run.

## Database

SQLite is the default for zero-setup local dev. For MySQL/Postgres, set the
`DB_*` vars in `.env` and re-run `php artisan migrate`. Nothing in Lite is
SQLite-specific.

## Real verification / reset emails

`MAIL_MAILER=log` (the default) writes emails to `storage/logs/laravel.log` so
the flows work offline. For real delivery set `MAIL_MAILER=smtp` (or `ses` /
`postmark` / `resend`) and the matching credentials, plus `MAIL_FROM_ADDRESS`
and `MAIL_FROM_NAME`.

## Account deactivation

Shipped as a self-service action on the dashboard. To make it admin-only,
delete the `account.deactivate` route and the "Danger zone" block in
`dashboard.blade.php` — the `is_active` flag, the `EnsureUserIsActive`
middleware, and the `LoginController` guard keep working, you just flip the flag
from your own tooling. To allow self-service **re**activation (Lite blocks it on
purpose), add a route that clears `is_active`/`deactivated_at` for a verified,
identity-confirmed request.
