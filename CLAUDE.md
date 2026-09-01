# CLAUDE.md

**Read [`AGENTS.md`](AGENTS.md) first** — it is the full guide for working in this
repository. This file is the quick reference.

## What this is

A small, conventional, documented Laravel 13 foundation — auth, a Bootstrap UI
shell, a real dashboard, and a few production patterns. A running, tested app,
not a skeleton. Built to be a starting point a coding agent can follow.

## Load-bearing rules

- `declare(strict_types=1);` in every PHP file. Currently 100% — keep it there.
- Conventional Laravel only: Blade (no Livewire/Inertia/SPA), database queues (no
  Redis/Horizon). If a task seems to need one, stop and ask.
- Thin controllers; non-trivial logic in a small dedicated class.
- Type parameters, returns, and properties. **PHPStan level 8 must stay at zero
  errors.** Fix the code, don't weaken `phpstan.neon` / `pint.json`.
- New behaviour and bug fixes need a Pest test matching the nearest existing one.
- The human owns architecture decisions. Propose, confirm, then implement.
- `config()` not `env()` outside config files. Update `docs/` when a pattern changes.

## Commands

```bash
composer run dev            # serve + queue + pail + vite
vendor/bin/pest             # tests (30)
vendor/bin/phpstan analyse  # level 8, zero errors
vendor/bin/pint --test      # style
```

## Map

`app/Http/Controllers/Auth` (laravel/ui) · `app/Http/Controllers/AccountController.php`
(the authenticated area) · `app/Http/Middleware` (`EnsureUserIsActive`,
`AddSecurityHeaders`) · `app/Support/SystemHeartbeat.php` · `routes/web.php` +
`routes/console.php` · `config/laraengine.php` (branding) · `tests/` · `docs/`.
