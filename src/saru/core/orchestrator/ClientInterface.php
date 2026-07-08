<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\orchestrator;

use saru\core\orchestrator\models\Health;
use saru\core\orchestrator\models\Server;
use saru\core\orchestrator\models\ServerHealth;
use saru\core\orchestrator\models\ServerList;
use saru\core\orchestrator\valueObjects\CreateServerOptions;
use saru\core\orchestrator\valueObjects\ListServersOptions;

interface ClientInterface
{
	public function getHealth() : Health;

	public function listServers(?ListServersOptions $options = null) : ServerList;

	public function getServer(string $id) : Server;

	public function getServerHealth(string $id) : ServerHealth;

	public function createServer(CreateServerOptions $options) : Server;

	public function deleteServer(string $id) : void;

	public function recordHeartbeat(string $id) : void;

	public function extendServerTtl(string $id) : void;

	public function adminBackup() : string;

	public function adminRestore(string $data) : void;

	public function setAccessToken(string $token) : void;
}
