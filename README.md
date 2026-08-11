# LaraEngine Lite

> 🚀 **Want RBAC, Stripe billing, a scoring engine, and a full membership-tier workflow on top of this?** Check out [LaraEngine](https://laraengine.dev) — the full starter kit this template is extracted from.

LaraEngine Lite is a free Laravel 13 starter kit: Bootstrap auth scaffolding, a custom UI shell, and a couple of small production-grade patterns worth copying — not a stripped-down teaser, a genuinely usable foundation.

## What's included

- **Full auth flow** — registration, login, email verification, password reset, and account deactivation (an `is_active` flag that logs a user out mid-session, not just blocks login).
- **Honeypot-protected registration** — a hidden field bots fill in and humans never see, plus a partial-signup capture pattern that records a lead the moment someone types their email, before the form is even submitted.
- **A custom Bootstrap UI shell** — not the stock Laravel UI scaffolding look, a restyled nav/footer/card system with its own Sass source.
- **Config-driven branding** — app name and domain read from `config/laraengine.php`, so rebranding is two env vars, not a find-and-replace.
- **A queue-worker heartbeat pattern** — a cache key updated every time the queue loops or processes a job, giving you a real "is my worker alive" signal from day one.
- **Security headers by default** — X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy, and Cross-Origin headers on every response, covered by its own test.
- **A Pest test suite and PHPStan level 8 config**, both actually configured and passing, not just mentioned in this README.

## What's not included

Role-based access control, Stripe billing, a scoring/membership-tier workflow, an admin panel, and the scraper/discovery pipeline are part of the full [LaraEngine](https://laraengine.dev) kit, not this free foundation. This repository is deliberately just auth, the UI shell, and the handful of patterns above.

## Tech stack

- Laravel 13, PHP 8.3+
- Blade + Bootstrap 5 (Sass) + Vite — no SPA framework, no Livewire/Inertia
- Database-driven queues (no Redis/Horizon required)
- SQLite by default for local dev; any Laravel-supported database works

## Quick start

Requirements: PHP 8.3+, Composer, Node 18+, npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
```

Then start the dev environment:

```bash
composer run dev
```

This runs the PHP dev server, a queue listener, `artisan pail` (log tailing), and the Vite dev server concurrently. Visit `http://localhost:8000` and register an account — the default mailer just logs verification emails to `storage/logs/laravel.log` instead of sending them, so grab the verification link from there.

## Testing and code quality

```bash
vendor/bin/pest              # full test suite
vendor/bin/phpstan analyse   # level 8, zero errors
vendor/bin/pint --test       # code style check
```

## License

MIT. See [`LICENSE`](LICENSE) — use it, modify it, ship it commercially, no attribution required.

---

> 💡 **Outgrowing the free version?** [LaraEngine](https://laraengine.dev) builds on everything here with Spatie RBAC, Laravel Cashier + Stripe billing, a working scraper/scoring pipeline, an admin panel, and a Pest test suite covering all of it.
