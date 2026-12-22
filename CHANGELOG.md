# Changelog

All notable changes to `sandermuller/repo-new` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

From `1.0.0` onwards `sandermuller/repo-new` follows standard SemVer — breaking changes ship as MAJOR (2.0.0+), additive as MINOR, fixes as PATCH. The pre-1.0 cadence (breaking-MINOR allowed) is closed; prior 0.x entries remain below as history.

## 1.5.0 - 2026-12-22

<!-- verified-sha: e32715bd842b89d993d973d86a1e7d2cddb72045 -->

## Added

- Added `--php=8.6` for packages. The default stays `8.4`. With repo-init 1.30.1, the CI of a new package tests each PHP version from its floor up to 8.6.

## Changed

- Changed `laravel-project` to PHP `^8.6`, the newest stable version. `--php=8.5` no longer works for it, and the machine that runs the scaffold needs PHP 8.6.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.4.0...1.5.0

## 1.4.0 - 2026-12-02

<!-- verified-sha: 9c8dfb49c67f3aa1e31e1cf8e076768fb4ef0a45 -->
### Added

- The wizard now asks for the root namespace and suggests one derived from the composer name. Set it without the prompt with `--namespace`, for example `--namespace='Acme\Tools\Queue'`. It does not apply to `laravel-project` or `skill-bundle`.

### Fixed

- A `sandermuller/*` package now gets the namespace `SanderMuller\…` instead of `Sandermuller\…`.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.6...1.4.0

## 1.3.6 - 2026-11-23

<!-- verified-sha: ab1a68b882bc274326771ea5905ca295c28c590b -->
### Changed

- Requires `sandermuller/repo-init: ^1.24`. A `laravel-project` scaffold now always gets the hihaho rule packs and `laravel-fluent-validation`.

### Deprecated

- `--with-hihaho-rules` and `--no-with-hihaho-rules` do nothing and print a warning. They will be removed in the next major.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.5...1.3.6

## 1.3.5 - 2026-11-17

<!-- verified-sha: 0f8c174a4bccbe79561a21fd0681fa1333535664 -->
### Fixed

- Fixed `skill-bundle` scaffolds showing the Pest commit note, though they have no tests.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.4...1.3.5

## 1.3.4 - 2026-11-17

<!-- verified-sha: 65c7305341dd19ca147581531cffc5c0a049a562 -->
### Changed

- A Pest scaffold without `--commit` now says to commit first, after the scaffold and in the handoff prompt.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.3...1.3.4

## 1.3.3 - 2026-11-17

<!-- verified-sha: dd0bfac70f8a62c3ab48996d69a820a45a0d6285 -->
### Changed

- Requires `sandermuller/repo-init` ^1.23.1.
- `laravel-project` scaffolds now end with a Rector and a Pint run.

### Fixed

- Fixed a fresh `laravel-project` failing PHPStan on five Laravel skeleton lines.
- Fixed PHPStan not starting on hihaho `laravel-project` scaffolds: the rules are no longer included twice.
- Fixed `composer-plugin` scaffolds writing a namespace that does not parse and no `phpstan.neon.dist`.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.2...1.3.3

## 1.3.2 - 2026-11-17

<!-- verified-sha: 7d96b07ecd56b9a56363c36f964327fd40148a67 -->
### Changed

- Requires `sandermuller/repo-init` ^1.23: scaffolds use `sandermuller/rector-preset` and `stolt/php-lean`.

### Fixed

- Fixed a false "hihaho rules NOT wired into rector.php" warning on hihaho `laravel-project` scaffolds.
- Stopped editing `rector.php` for the test framework; the Rector preset detects PHPUnit itself.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.1...1.3.2

## 1.3.1 - 2026-09-28

<!-- verified-sha: a85b3fa40688f7abab66a9aed2f4f946f4ef09ae -->
### Changed

- Requires `sandermuller/repo-init` ^1.19.

### Fixed

- Fixed `--license=MIT` laravel-projects getting no `LICENSE` file with repo-init 1.19.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.3.0...1.3.1

## 1.3.0 - 2026-09-28

<!-- verified-sha: 6d80150ec1800b6d3ef59417fb962af7284cca61 -->
### Breaking

- laravel-project now defaults to `"license": "proprietary"` with no `LICENSE` file. Pass `--license=MIT` to keep MIT.

### Added

- Added `--license=MIT|proprietary` to override the default license for any category.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.2.1...1.3.0

## 1.2.1 - 2026-09-27

<!-- verified-sha: 080f9d862a7f6292b9fcdcd77859a17a5e1a6dd6 -->
### Changed

- Requires `sandermuller/repo-init` ^1.18.

### Fixed

- Fixed `--laravel=^13.0` laravel-packages getting Laravel 12 CI jobs that cannot install.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.2.0...1.2.1

## 1.2.0 - 2026-09-27

<!-- verified-sha: 901eeb98ccf1dd73f1261e9e5194630919509cb9 -->
### Breaking

- `--php=8.3` and unknown values now exit 65; packages accept 8.4 (default) or 8.5, laravel-project 8.5.
- Non-hihaho laravel-packages now get a plain `ServiceProvider`. Keep the spatie base with `--variant=spatie`.
- rector-extension now defaults to Pest for non-hihaho vendors.
- Requires `sandermuller/repo-init` ^1.17.

### Added

- Added `--variant=sander|spatie` for laravel-package.
- Added `--with-health-checks` for laravel-project.
- `--with-hihaho-rules` is negatable and on by default for hihaho laravel-projects.

### Changed

- `--test-framework` now rewrites test deps, scripts, CI command and Rector config on every stub.
- `--php=8.5` moves every workflow PHP pin to 8.5.
- A failed `boost sync` now fails the run.
- Deprecated `--with-security-advisories`; it does nothing.
- Default laravel-package Laravel range is `^12.0||^13.0`.

### Fixed

- Fixed `.config/boost.php` not parsing when skill tags were picked.
- Fixed laravel-package + Pest failing at `composer require`.
- laravel-project now installs HSTS, registers security middleware, raises `require.php` to `^8.5`, and appends the README.
- laravel-project keeps the `boost.json` and `.mcp.json` written by `laravel new --boost`.
- An explicit `allow-plugins: false` is no longer overwritten.

**Full changelog:** https://github.com/SanderMuller/repo-new/compare/1.1.1...1.2.0

## 1.1.1 - 2026-06-13

<!-- verified-sha: 82b4def5c3275d8e4727514cad83dee32a08f17e -->
### Fixed

- **`nesbot/carbon` is now declared in `require`.** `PlaceholderSubstituter` uses `Carbon\Carbon` for
  the `__YEAR__` placeholder (enforced by `DateFuncCallToCarbonRector` in `rector.php`), but the
  package was only present transitively. A clean `composer global require sandermuller/repo-new`
  did not pull it, so `repo new` aborted with `Class "Carbon\Carbon" not found` before scaffolding.
  Declaring it as a runtime dependency fixes scaffolding on a fresh global install.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/1.1.0...1.1.1

## 1.1.0 - 2026-06-09

<!-- verified-sha: 63c4e720a52467b42a75a94370889b40d73ba0ec -->
First MINOR since the 1.0.0 stability declaration. Adds first-run self-sync of the wizard's own AI skills, tracks the `sandermuller/repo-init` 1.6 scaffolding baseline (boost config under `.config/`, `package-boost-php` 1.0 wiring), and fixes a silently-vacuous `.lpv` in repo-new's own repo. No CLI flags or wizard prompts changed.

### Added

- **Self-sync boost skills to user scope on first run.** `bin/repo` now calls `BoostAutoSync::syncUserScopeOnce()` after autoloader resolution, before dispatch — the first `repo` invocation after `composer global require sandermuller/repo-new` syncs the package's allowed-vendor skills (`sandermuller/boost-skills`) into the user scope (`~/.claude/skills/`, `~/.codex/skills/`, …). Sentinel-gated per `package@version`, honors `BOOST_SKIP_AUTOSYNC=1`, runs in-process (no subprocess), and never blocks the CLI on failure (a sync error emits a one-line stderr warning and the wizard proceeds).

### Changed

- **Scaffolding baseline tracks `sandermuller/repo-init` 1.6** (`^1.0` → `^1.6`). `repo new …` now copies the current repo-init stubs: boost config lives at `.config/boost.php`, generated packages wire `sandermuller/package-boost-php` and the `PackageBoostPhp\Scripts\AutoSync` autosync callback, and the `.config/boost.php` `withTags([...])` form is array-wrapped.
- **Boost toolchain bumped** — `sandermuller/boost-skills` `^2.0` → `^2.4`, `sandermuller/package-boost-php` `^1.0` added, `sandermuller/boost-core` floats to 1.x transitively. repo-new's own autosync hooks moved to the `PackageBoostPhp\Scripts\AutoSync` façade and `sync-ai` to `vendor/bin/boost sync`.

### Fixed

- **`.lpv` validated nothing.** repo-new's own `.lpv` was written in `.gitattributes` syntax (each line carried an `export-ignore` suffix), so `lean-package-validator` built a glob that matched zero files and `validate` passed vacuously. Rewrote `.lpv` to bare glob patterns (the canonical form) and completed the managed `.gitattributes` block (`CHANGELOG.md` plus committed nested children), so `composer validate-gitattributes` now exercises the export-ignore set for real on a clean checkout.

### Internal

- Scaffolder smoke test, `PlaceholderSubstituter` substitution test, and the substituter's doc comment updated for repo-init 1.6's array-wrapped `withTags([...])` stub.

### Upgrading

```bash
composer global update sandermuller/repo-new
```
The first `repo` run afterwards performs the one-time user-scope skill sync described above. Set `BOOST_SKIP_AUTOSYNC=1` to opt out. Same wizard, same flags as 1.0.0.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/1.0.0...1.1.0

## 1.0.0 - 2026-05-23

**1.0.0 is a stability declaration**, not a feature release. Functionally identical to 0.8.0 — no CLI, wizard, flag, or scaffolded-output changes. From this version on `sandermuller/repo-new` follows standard SemVer: breaking changes ship as MAJOR (2.0.0+), additive as MINOR, fixes as PATCH. The pre-1.0 cadence (breaking-MINOR allowed) is closed; the prior 0.x entries remain in `CHANGELOG.md` as history.

### What 1.0.0 ships

- **`sandermuller/repo-init` constraint bumped from `^0.8.1` to `^1.0`** — tracks repo-init's own 1.0.0 stability declaration (the SemVer caret on `0.x` blocked 1.0+ from floating, so an explicit bump is required). repo-init 1.0.0 itself is doc-reconciliation only — its stub, phase, and `references/per-category-deps.yml` content is identical to 0.8.1, so the scaffolded output of `repo new ...` is unchanged.
- **`sandermuller/boost-core` floats to 0.6.2 transitively** — the boost-core release that surfaces `N tagged skill(s) currently filtered out` on `composer install` when a consumer's `withTags()` is empty. repo-new's own `boost.php` declares `withTags(Tag::Php, Tag::Github)` since 0.8.0, so the nudge won't fire here; the upgrade is silent.
- **`CHANGELOG.md` preamble** — pre-1.0 cadence note replaced with a 1.0+ standard-SemVer commitment.

### Versioning from here

- **MAJOR** (2.0.0+) — breaking changes: removed or renamed CLI flags, wizard prompts that change the answer set, category removals, changes to the scaffolded-output shape that existing consumers cannot recover from automatically.
- **MINOR** — additive only: new category, new wizard prompt with a non-breaking default, new flag, new opt-in.
- **PATCH** — fixes: doc reconciliations, bug fixes, dep-constraint bumps within the umbrella SemVer compatible ranges.

### Upgrading

```bash
composer global update sandermuller/repo-new
```
No further steps. Same wizard, same flags, same scaffolded output as 0.8.0.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.8.0...1.0.0

## 0.8.0 - 2026-05-23

### What changed

- **`sandermuller/repo-init` constraint bumped to `^0.8.1`.** Scaffolded repos now ship the 0.8.x stubs — most visibly, the boost-core 0.6 migration:
  
  - `sandermuller/boost-core` is `type: library` rather than a Composer plugin, so scaffolded `composer.json` no longer pre-allows it via `config.allow-plugins`.
  - Scaffolded `post-install-cmd` / `post-update-cmd` callbacks invoke `BoostAutoSync::run` (silent on no-op installs) instead of `::runWithSummary`. The user-invoked `composer sync-ai` script remains on `::runWithSummary` so an explicit sync still echoes its result.
  
- **`sandermuller/boost-skills` adopted as the dev-time AI-skills source-of-truth.** Twelve previously-local skills under `.ai/skills/` are now shipped by the vendor package, deduplicated against `package-boost-php` and `repo-init`. `boost.php` declares `withTags(Tag::Php, Tag::Github)` so the full PHP-on-GitHub skill set syncs into the local agent surface.
  
- **`config.allow-plugins` cleaned up.** `sandermuller/boost-core` is no longer a plugin; `sandermuller/package-boost-php` was transitively removed by the `repo-init` cascade. Both entries dropped from repo-new's own `composer.json`.
  

### Upgrading

```bash
composer global update sandermuller/repo-new
```
No CLI flag or interactive-prompt changes — the wizard behaves identically. The differences land in the scaffolded output: new `repo new ...` invocations produce repos aligned with the boost-core 0.6 family.

If you maintain consumer repos created by earlier `repo-new` versions, the boost-core 0.6 migration also applies to them — see `sandermuller/boost-core`'s `UPGRADING.md` for the consumer-side steps.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.7.0...0.8.0

## 0.7.0 - 2026-05-21

### Added

- **`boost-skills` skill-tag picker.** Scaffolded package repos get a `->withTags(...)` call in their `boost.php` selecting which `sandermuller/boost-skills` capability sets to sync. The wizard presents `php` / `frontend` / `github` / `jira` as a checklist (package categories pre-select `php`, since a PHP package wants boost-skills' backend-quality / pre-release set); `--skill-tags=php,jira` sets them non-interactively. `laravel-project` uses `laravel/boost` — it has no `boost.php` and skips the question.

### Changed

- **Bumped `sandermuller/repo-init` to `^0.7.0`** — which ships the `withTags`-templated `boost.php` stub and the `shared-stub-skip` key in `per-category-deps.yml`.
- **Per-category shared-stub skipping is now data-driven.** Which `stubs/shared/` files a category omits (`laravel-project` skips `boost.php`; `skill-bundle` skips the PHP toolchain) is read from repo-init's `shared-stub-skip` key instead of hardcoded — the skip lists always track the canonical baseline.

### Fixed

- **Invalid `--skill-tags` / `--plugin-shape` / `--test-framework` values now produce a clean error message** and exit code, instead of an uncaught exception.

### Upgrade notes

`composer global update sandermuller/repo-new` pulls repo-init 0.7.0 automatically. No breaking changes — newly scaffolded package repos gain a `boost.php` `->withTags(...)` line, and the wizard has one extra step (skill tags, defaulting to `php`).

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.6.0...0.7.0

## 0.6.0 - 2026-05-21

### Changed

- **Bumped `sandermuller/repo-init` to `^0.6.0`.** repo-init 0.6.0 adds `stubs/shared/boost.php` — a boost-core config declaring which AI agents and dependency vendors `boost sync` writes to. repo-new now scaffolds it into every package category, so a freshly generated package has its boost-core config committed and ready (and `composer install` / `update` auto-syncs the AI tooling).
- **`laravel-project` omits `boost.php`.** Laravel applications use `laravel/boost`, not `sandermuller/boost-core`, for AI-asset sync — so `laravel-project` scaffolds correctly skip the boost-core `boost.php`. Every other category gets it.

### Upgrade notes

`composer global update sandermuller/repo-new` pulls repo-init 0.6.0 automatically. No CLI or flag changes — `repo new` behaves exactly as in 0.5.0; newly scaffolded package repos simply gain a `boost.php`.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.5.0...0.6.0

## 0.5.0 - 2026-05-20

### Added

- **New `skill-bundle` category.** A seventh scaffold category for boost-core skill bundles — packages that ship pure-markdown AI skills under `resources/boost/skills/` with no PHP source and no test runner. Selectable interactively or via `--type=skill-bundle`. It scaffolds a lean repo: `sandermuller/boost-core` as the runtime dependency, Pint + `lean-package-validator` for tooling, and skips the PHP toolchain (PHPStan, Rector, PHPUnit, `.mcp.json`, the `phpstan` / `rector-check` workflows) that the code-bearing categories get.
- **`consumes-shared-dev-deps` support.** `PerCategoryDeps` now honors the `consumes-shared-dev-deps` key in `repo-init`'s `per-category-deps.yml` — when a category sets it to `false`, its dependency set comes solely from its own `mandatory` block, skipping the shared dependency lists.

### Changed

- **Bumped `sandermuller/repo-init` to `^0.5.0`.** repo-new 0.5.0 requires repo-init 0.5.0+, which ships the `skill-bundle` stubs and `per-category-deps.yml` entry. The existing six categories also pick up repo-init 0.5.0's corrected per-category boost-family packages and `post-install-cmd` / `post-update-cmd` scripts.
- **`laravel-package` always scaffolds the `spatie/laravel-package-tools` shape.** The generated service provider extends `Spatie\LaravelPackageTools\PackageServiceProvider` with a declarative `configurePackage()`.
- **`RepoInitLocator` resolves repo-new's own pinned `repo-init` first.** It previously preferred an ambient global install, which could resolve a `repo-init` version different from the one repo-new's `composer.json` pins. The lookup now tries repo-new's own resolved dependency (deterministic, install-relative) before any global or ambient copy.

### Removed

- **BREAKING — the `--variant` flag is removed.** `laravel-package` no longer offers a "Sander-style or Spatie-style?" choice — it is always `spatie/laravel-package-tools`-based. `--variant=sander` and `--variant=spatie` now error.

### Upgrade notes

If you scripted `repo new --type=laravel-package --variant=...`, drop the `--variant` flag — `laravel-package` is always `spatie/laravel-package-tools`-based now. Every other category is unaffected. `composer global update sandermuller/repo-new` pulls repo-init 0.5.0 automatically.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.4.0...0.5.0

## 0.4.0 - 2026-05-20

### Changed

- **Bumped `sandermuller/repo-init` floor from `^0.3.0` to `^0.4.0`.** Aligns repo-new with the boost-core 0.4.0 family release — `repo-init 0.4.0`, plus `package-boost-php 0.4.0` and `boost-core 0.4.0` pulled transitively. The wizard's behaviour is unchanged: the `references/per-category-deps.yml` schema and the `stubs/` layout repo-new consumes are identical in repo-init 0.4.0.

### Upgrade notes

`composer global update sandermuller/repo-new` picks up `repo-init 0.4.0` and `boost-core 0.4.0` automatically.

repo-init 0.4.0 changes where globally-installed packages place their AI skill files under your home directory: `~/.{agent}/skills/repo-init/` becomes `~/.{agent}/skills/sandermuller__repo-init/`, namespaced by the full `vendor__package` slug. boost-core's migrator performs a one-time, ownership-checked rename of the legacy directory on the first global update — no manual action needed. Project-scope `.claude/skills/` directories are unaffected.

repo-new itself is unaffected by this path change: it locates the installed `repo-init` through Composer's vendor directories, never the agent skill directory.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.3.0...0.4.0

## 0.3.0 - 2026-05-18

### Added

- **New `composer-plugin` category.** Sixth wizard category for framework-agnostic Composer plugins (event subscribers, command providers, etc.). Selectable via the interactive prompt or `--type=composer-plugin`.
- **`--plugin-shape` option** with matching interactive prompt. Values: `command-provider | event-subscriber | both | none` (default `none`). Drives the `src/Plugin.php` skeleton selection from `sandermuller/repo-init`'s `stubs/composer-plugin/src/Plugin.{shape}.php` variants and decides whether `src/CommandProvider.php` ships in the scaffold.
- **Vendor-driven `composer-plugin` test framework default** — Pest for `sandermuller/*`, PHPUnit for `hihaho/*`, matches existing per-vendor convention. `--test-framework` overrides as before.
- **Handoff template** for `composer-plugin` scaffolds with new `{PLUGIN_SHAPE}` placeholder.

### Changed

- **Bumped `sandermuller/repo-init` floor to `^0.3.0`** so the wizard reads the new `composer-plugin` section from `references/per-category-deps.yml` and resolves the new stub variants.
- **Scaffold-time AI sync command swapped** from `vendor/bin/testbench package-boost:sync` to `vendor/bin/boost sync` in both `LaravelProjectScaffolder` and `PackageScaffolder`. The standalone `boost` binary is shipped by `sandermuller/boost-core` (pulled transitively via `sandermuller/package-boost-php`) and works in both Laravel apps and package dev installs. The old testbench-routed path was a silent no-op for `laravel-project` scaffolds (testbench is package-dev only).

### Removed

- **Dropped `sandermuller/package-boost`** from `require-dev`. Superseded by `sandermuller/package-boost-php` + `sandermuller/boost-core` (the new framework-agnostic split), pulled transitively via `repo-init`.

### Internal

- `boost.php` shipped at repo root (boost-core convention; agents enabled: claude-code, copilot, codex).
- `composer.json` `config.allow-plugins` extended for `sandermuller/boost-core` + `sandermuller/package-boost-php`.
- `AGENTS.md`, `CLAUDE.md`, `.agents/skills/`, `.claude/skills/`, `.github/skills/` untracked — boost-core's managed `.gitignore` block now owns regeneration via `vendor/bin/boost sync`.

### Upgrade notes

Consumers installing via `composer global require sandermuller/repo-new` will pick up the new `repo-init 0.3.0` baseline and `boost-core 0.3.x` automatically. On first install you will be prompted to allow the two new composer plugins; accept both.

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.2.0...0.3.0

## 0.2.0 - 2026-05-17

**Full Changelog**: https://github.com/SanderMuller/repo-new/compare/0.1.0...0.2.0

## 0.1.0 - 2026-05-17

**Full Changelog**: https://github.com/SanderMuller/repo-new/commits/0.1.0

## [Unreleased]

### Added

- New sixth category `composer-plugin` (Composer plugins / boost-style tooling). Detection via `composer.json` `type: composer-plugin` in the wizard; available via interactive prompt and `--type=composer-plugin`.
- New `--plugin-shape` CLI option (and matching interactive prompt) for `composer-plugin`. Values: `command-provider|event-subscriber|both|none`. Default `none`. Drives `src/Plugin.php` skeleton selection from repo-init's `stubs/composer-plugin/src/Plugin.{shape}.php` variants and decides whether `src/CommandProvider.php` ships.
- `composer-plugin` default test framework follows the vendor-driven rule (sandermuller → pest, hihaho → phpunit; override via `--test-framework`).
- Handoff template `composer-plugin.txt` with new `{PLUGIN_SHAPE}` placeholder.
