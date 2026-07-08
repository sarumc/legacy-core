# Project Documentation

Documentation regenerated for every release.

## Architecture

```
src/saru/core/
├── Core.php                     # Plugin entry, service registry (provider + orchestrator)
├── api/
│   ├── orchestrator/            # Minestrate server-provisioning API client
│   │   ├── ClientInterface.php
│   │   ├── MinestrateClient.php
│   │   ├── exceptions/          # AuthenticationException, MinestrateException, etc.
│   │   ├── models/              # Server, Health, ServerList, ServerState, etc.
│   │   ├── valueObjects/        # CreateServerOptions, ListServersOptions
│   │   └── PocketMine/          # HeartbeatScheduler, HeartbeatTask
│   └── rest/                    # REST API client (SaruMC Go backend)
│       ├── RestClient.php       # Guzzle-based HTTP client (X-API-Key auth)
│       ├── RESTProvider.php     # Named-query → REST translator (extends Provider)
│       ├── IProvider.php        # Data-provider interface
│       ├── Provider.php         # Abstract provider base
│       └── exception/           # RestException, RestConnectionException, RestServerException
├── command/
│   ├── CommandLoader.php        # Registers all commands + permissions
│   ├── CommandListener.php      # Packet intercept for Commando
│   ├── args/                    # Custom argument types (RankArgument, TargetPlayerArgument)
│   ├── cosmetics/               # DisguiseCommand, UnDisguiseCommand
│   ├── player/                  # LobbyCommand, PingCommand, PrivateMessageCommand, etc.
│   └── staff/                   # RankCommand
├── events/                      # PocketMine event listeners + custom events
├── games/                       # Game lifecycle (Game, GameManager, GameState)
├── network/                     # Cross-server player aggregation + transfer
├── player/                      # CustomPlayer, ERank, CustomPermissions, Scoreboard, Ban
├── translation/                 # Multi-language translation manager
└── utils/                       # Emotes, Internet, PlayerUtils, Unicode
```

### Core Responsibilities

| Role | Module |
|------|--------|
| Translation | `translation/` |
| Listeners | `events/` + `network/NetworkListener` |
| Permissions + rank behaviors | `player/ERank`, `player/CustomPermissions`, `player/CustomPlayer` |
| Scoreboard | `player/Scoreboard` |
| Player centralization (Docker) | `network/Network` |
| Lobby / MOTD | `command/player/LobbyCommand` |
| REST API communication | `Core::getProvider()` → `api/rest/RESTProvider` |
| Orchestrator communication | `Core::getOrchestrator()` → `api/orchestrator/MinestrateClient` |
