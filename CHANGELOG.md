# Changelog

All notable changes to LaraEngine Lite are recorded here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added

- **`docs/`** — `architecture.md` (what ships, the middleware flow, every pattern
  explained) and `customization.md` (rebrand, build your app area, CSP, health
  endpoint, databases, mail).
- **A real dashboard** (`AccountController` + `resources/views/dashboard.blade.php`)
  replacing the placeholder: account/profile panel, live queue + scheduler
  heartbeat status, and a self-service account-deactivation action.
- **`App\Support\SystemHeartbeat`** — the read side of the heartbeat pattern.
  Reports `healthy` / `stale` / `unknown` for the queue worker and scheduler,
  and tolerates a malformed cache value.
- **`POST /account/deactivate`** (`account.deactivate`) — self-service
  deactivation wired to the existing `is_active` flag and `EnsureUserIsActive`
  middleware.
- **`PartialSignupFactory`** and `HasFactory` on the `PartialSignup` model.
- 23 tests: partial-signup capture and conversion, password reset (including
  single-use tokens), self-service deactivation, branding config, the landing
  page's SEO markup, and the `SystemHeartbeat` reader. Suite is now 30 tests.

### Changed

- Branding copy corrected to "two env vars" (`LARAENGINE_APP_NAME`,
  `LARAENGINE_DOMAIN`) everywhere it appeared as "four"; `LARAENGINE_DOMAIN` now
  renders in the site footer instead of being read nowhere.
- Default meta/OG description in the layout no longer references a
  scoring/membership workflow that only exists in the paid kit.
- `README.md` documents the dashboard, the heartbeat reader, the accurate test
  count, and links `docs/`.

### Removed

- The two stock `ExampleTest` stubs that padded the test count.
- Dead `$source` computation in `RegisterController::registered()`.

## [0.1.0] - 2026-08-11

### Added

- Initial release: Laravel 13 + `laravel/ui` Bootstrap auth (register, login,
  enforced email verification, password reset), account activation flag and
  mid-session enforcement middleware, honeypot-protected registration with
  partial-signup capture, queue-worker and scheduler heartbeat writers, default
  security-headers middleware, config-driven branding, a custom Bootstrap 5 Sass
  UI shell, and a Pest test suite with PHPStan level 8 and Pint configured.
