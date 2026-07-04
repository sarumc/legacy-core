# Core

Foundation plugin for the SaruMC network. Every other plugin depends on this.

## Features

### Database abstraction
- Singleton `Database::getProvider()` — REST, MySQL, or Redis
- `IProvider` interface: `executeSelect`, `executeInsert`, `executeChange`, `executeGeneric`
- REST provider talks to [rest-api](https://github.com/SaruMC/rest-api) via Guzzle + X-API-Key
- Atomic endpoints for banana/host deltas, sanction deactivation, player summary
- Minestrate orchestrator via `Database::getOrchestrator()`

### Commands (10)
| Command | Description |
|---------|-------------|
| `/afk` | Toggle AFK status |
| `/disguise` | Disguise as another player |
| `/friend` | Manage friends (add/remove/accept/deny/list) |
| `/host` | Host UHC match (start/scatter/heal/border/stop) |
| `/lobby` | Teleport to lobby |
| `/msg` | Private message |
| `/ping` | Check latency |
| `/profile` | View player profile (rank, bananas, hosts, sanctions) |
| `/settings` | Manage player settings (language, PM, scoreboard) |
| `/team` | UHC team management (create/join/leave/invite/kick/list) |
| `/undisguise` | Remove disguise |
| `/vanish` | Staff vanish |

### Translations
- 3 languages: English, French, Spanish
- `TranslationManager`: static singleton, 3-tier fallback
- 120+ keys per language

### Events
- `PlayerListener`: creation, join/quit, chat (staff chat, disguise)
- `ProjectileListener`: ender-pearl teleportation
- `NetworkListener`: whitelist, packet filtering, latency callbacks

### Games
- `Game` base class: lifecycle, player management, Minestrate server options
- `GameManager` singleton: `launch()`, `stop()`, `tick()`, `heartbeat()`
- `GameState` enum: WAITING → STARTING → RUNNING → STOPPING → STOPPED

### Network
- Cross-network player counts via Minestrate orchestrator
- `getRemoteServers()`, `getNetworkPlayerCount()`, `getServerPlayerCounts()`
- `transferToGameServer()`, `broadcast()`, `broadcastLocalized()`

### Player
- `CustomPlayer` extends PMMP Player with: rank, bananas, hosts, language, vanish, AFK
- Sanction methods: `ban()`, `unban()`, `mute()`, `unmute()`, `warn()`, `report()`
- Appearance: `saveOriginalAppearance()`, `restoreOriginalAppearance()`

## Architecture

```
core/src/saru/core/
├── Core.php                   # Plugin entry
├── api/Scoreboard.php         # Scoreboard base class
├── command/                   # CommandLoader + 12 commands
├── database/
│   ├── Database.php           # Singleton provider registry
│   ├── Promise.php            # Promise implementation
│   ├── models/                # Ban, Mute, Warn, Report
│   └── provider/              # IProvider, REST/MySQL/Redis
├── events/                    # Event, PlayerListener, ProjectileListener
├── games/                     # Game, GameManager, GameState
├── network/                   # Network, NetworkListener
├── player/                    # CustomPlayer, ERank, PlayerMessageType
├── translation/               # TranslationManager
└── utils/                     # Internet, PlayerUtils, gamedata
```

## Dependencies

- `guzzlehttp/guzzle` — HTTP client for REST provider
- `minestrate/php-client` — Minestrate orchestrator client
- `cortexpe/commando` — command framework
- PMMP extensions: mysqli, igbinary, openssl, curl, redis, zlib
