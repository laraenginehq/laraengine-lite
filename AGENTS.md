# AGENTS.md — working in LaraEngine Lite

Guidance for coding agents (Claude Code, Cursor, Codex, …) working in this
repository. Humans: read this first for orientation.

## What this is

LaraEngine Lite is a **small, conventional, documented Laravel 13 foundation** —
auth (register / login / verify / reset / deactivate), a Bootstrap UI shell, a
real dashboard, and a handful of production-grade patterns. It is a running,
tested app, not a skeleton. You are extending it, not scaffolding one.

It exists to be a starting point a coding agent can actually follow: one obvious
way to do things, real docs, and a test suite as a guardrail.

## How to work here — the loop

1. **Read before writing.** This file, then `docs/architecture.md` (what's here
   and how it fits together) and `docs/conventions.md` (the coding rules).
2. **The human decides the architecture.** Propose an approach, confirm it, then
   implement. Don't invent new structural patterns.
3. **Implement against the existing structure** (below).
4. **Verify.** `vendor/bin/pest`, `vendor/bin/phpstan analyse` (level 8, zero
   errors), `vendor/bin/pint --test`. New behaviour needs a test.
5. **Update the docs** in the same change if you changed a pattern or workflow.

## Where things live

| Path | What |
|---|---|
| `app/Http/Controllers/Auth` | `laravel/ui` auth controllers, restyled. |
| `app/Http/Controllers/AccountController.php` | The whole authenticated area — dashboard + self-service deactivation. Add your app's routes here or alongside. |
| `app/Http/Middleware` | `EnsureUserIsActive` (`user.active` alias), `AddSecurityHeaders` (global). |
| `app/Models` | `User` (with `is_active` / `deactivated_at`), `PartialSignup`. |
| `app/Support` | Stateless helpers — `SystemHeartbeat` reads the queue/scheduler heartbeat cache keys. |
| `app/Providers/AppServiceProvider.php` | Writes the queue-worker heartbeat on queue events. |
| `routes/web.php` | Auth routes + the authenticated group (`auth`, `user.active`, `verified`). |
| `routes/console.php` | The scheduler heartbeat command. |
| `config/laraengine.php` | Branding (`app_name`, `domain`). |
| `resources/views` | Blade + Bootstrap 5 (Sass, Vite). No SPA. |
| `tests/Feature`, `tests/Unit` | Pest (30 tests) — some older PHPUnit classes coexist. |
| `docs/` | `architecture.md`, `conventions.md`, `customization.md`. |

## Conventions (short version — full list in `docs/conventions.md`)

- **`declare(strict_types=1);` in every PHP file.** Currently 100%.
- **Conventional Laravel only.** Blade, not Livewire/Inertia/an SPA. Database
  queues, not Redis/Horizon. If a task seems to need one of these, stop and ask.
- **Thin controllers.** Non-trivial logic goes in a small class under `app/`
  (add a `Services/` namespace if you're introducing one — and say so).
- **Type everything.** PHPStan level 8 is the bar; fix the code, don't weaken
  `phpstan.neon` or `pint.json`.
- **Tests are required** for new behaviour and bug fixes; match the nearest
  existing test.
- **Config via `config()`**, never `env()` outside a config file.

## Commands

```bash
composer run setup          # install deps, .env, key, migrate, build
composer run dev            # serve + queue listener + pail + vite, concurrently
vendor/bin/pest             # full test suite (30 tests)
vendor/bin/phpstan analyse  # level 8 — must be zero errors
vendor/bin/pint --test      # code style — must pass
```

Register an account at `http://localhost:8000`; the verification link is written
to `storage/logs/laravel.log` by the default mailer.

## What "done" looks like

Feature works following the patterns above · `pest`, `phpstan analyse`, and
`pint --test` all pass · new behaviour has a test · any pattern change is
reflected in `docs/`.

## Outgrowing Lite

The full [LaraEngine](https://laraengine.dev) kit builds on this with Spatie
RBAC, Laravel Cashier + Stripe billing, an admin panel, and a worked data
pipeline — same conventions, same agent-directed workflow.
