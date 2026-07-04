<?php

declare(strict_types=1);

namespace Minestrate;

use Minestrate\Models\Health;
use Minestrate\Models\Server;
use Minestrate\Models\ServerHealth;
use Minestrate\Models\ServerList;
use Minestrate\ValueObjects\CreateServerOptions;
use Minestrate\ValueObjects\ListServersOptions;

interface ClientInterface
{
    public function getHealth(): Health;

    public function listServers(?ListServersOptions $options = null): ServerList;

    public function getServer(string $id): Server;

    public function getServerHealth(string $id): ServerHealth;

    public function createServer(CreateServerOptions $options): Server;

    public function deleteServer(string $id): void;

    public function recordHeartbeat(string $id): void;

    public function extendServerTtl(string $id): void;

    public function adminBackup(): string;

    public function adminRestore(string $data): void;

    public function setAccessToken(string $token): void;
}
