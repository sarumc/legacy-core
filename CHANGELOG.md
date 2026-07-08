# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- `SanctionTrait` + `DataTrait` — CustomPlayer split from 750 lines to 330
- `PlayerIdentity` interface for testable sanction checks
- `Network::$api` static DI hook for testing
- `Core::setApi()` / `Core::setOrchestrator()` for test injection
- Health-check-based player counts in `Network::getRemotePlayerCount()`
- `ServerHealth::$players` field from orchestrator health endpoint
- `RestApi` interface with 40+ domain methods (`addBananas()`, `applyBan()`, …)
- `RestApiClient` — Guzzle implementation aligned to real REST endpoints
- `RankCommand` (`/rank <player> [rank]`) for staff rank management
- `ERankTest`, `GameStateTest`, `TranslationManagerTest`, `RestApiClientTest`
- PHPStan level 5 with zero errors
- PHP 8.2 + 8.3 CI matrix
- `phpunit.xml.dist`
- `CHANGELOG.md`

### Changed
- **Structure:** `api/` folder removed — `database/` + `orchestrator/` at top level
- **REST API:** Named-query system (`executeSelect('player.check')`) replaced by domain methods
- **Network:** Player counts collected via per-container health checks, not `listServers` snapshots
- **Permissions:** `addPermissions()` no longer creates duplicate attachments; `removePermissions()` properly sets `false`
- **Sanctions:** `warn()`, `ban()`, `mute()` now check `canApplySanction()` return before applying
- `CustomPlayer` split into `SanctionTrait` + `DataTrait`
- `Internet::getGeolocation()` uses `json_decode` + curl instead of `unserialize()` + `file_get_contents`
- Country code fallback: `"us","gb","au","nz","ca","ie"` → `"en"`; `"fr","be","lu","ch","mc"` → `"fr"`; `"es","mx","ar","co","cl","pe"` → `"es"`
- `TranslationManager` regex fixed: `%%` no longer broken into `%s%s`
- Dependencies pinned (`cortexpe/commando` to commit hash)
- CI: 4 gates (lint → cs → phpstan → phpunit)
- LICENSE fixed: GPL-3.0 → LGPL-3.0-or-later (matches source headers)

### Removed
- `VanishCommand`, `HostCommand` — dead commands
- `AFKCommand`, `FriendCommand`, `TeamCommand` — deleted stubs
- `database/Provider`, `database/IProvider`, `database/RESTProvider` — replaced by `RestApiClient`
- `Promise.php` — unused
- `Ban` model — unused (sanctions use raw arrays)
- `api/` directory — flattened into `database/` + `orchestrator/`
- `command/lists/` — flattened to `command/cosmetics/`, `command/player/`, `command/staff/`
- `ChatUtils` dead reference in `DisguiseCommand`
- `ext-http`, `ext-redis` from `composer.json` (unused)

### Fixed
- Path traversal: `rawurlencode()` on all URL segments in REST + orchestrator clients
- Double `/api/v1/` prefix in `RestApiClient` helpers
- `ServerHealth` / `MinestrateClient` missing `return` statement
- `LobbyCommand`: `$server->region` → `$server->labels['region']`, added missing `$port` to `transfer()`
- `ProfileCommand`: string `$args['player']` resolved via `Network::getOnlinePlayerByPrefix()`
- `RankCommand`: `$args[0]`/`$args[1]` → `$args['player']`/`$args['rank']` (Commando keys)
- `SettingsCommand`: `sendLocalizedMessage` missing `PlayerMessageType` param
- `CustomPlayer::isAlive()`: `=== 0` → `=== GameMode::SURVIVAL`
- `CustomPlayer::initPlayer()`: `addPermissions()` now called for new players
- `CustomPlayer::initPlayer()`: `getIp()` null-coalesced
- `GameManager`: crash-safe `onStop()`/`tick()`/`prune()` (try/catch, server leak fixed)
- `Emotes.php` / `Unicode.php`: doubled namespace prefix fixed
- `CommandLoader`: dead `AFKCommand`/`FriendCommand`/`TeamCommand` references removed
- Silent `catch(\Throwable) {}` blocks now log warnings
- CRLF → LF across all source files

## [0.1.3] — 2026-07-07

### Added
- `RESTProviderTest` — 19 tests with Guzzle MockHandler

### Fixed
- Build scripts adapted for rework
- PHAR stub path corrected
- CI: `contents:write` permission for release workflow

## [0.1.1] — 2026-07-05

### Fixed
- CI: `ncipollo/release-action@v1.21.0` for Node 24 support
- Release workflow: pin action, add phar size check

## [0.1.0] — 2026-07-04

### Added
- Initial release
- Core plugin with database abstraction (REST/MySQL/Redis)
- 12 commands: `/afk`, `/disguise`, `/friend`, `/host`, `/lobby`, `/msg`, `/ping`, `/profile`, `/settings`, `/team`, `/undisguise`, `/vanish`
- Translation system (en/fr/es)
- Game lifecycle management (Game, GameManager, GameState)
- Network player utilities
- CustomPlayer with rank, banana, host, sanction system
- Minestrate orchestrator client
- Scoreboard system
- CI: lint + cs on push/PR
- Release: PHAR build + GitHub Release on tag
