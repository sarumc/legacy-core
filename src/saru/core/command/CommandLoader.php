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

namespace saru\core\command;

use CortexPE\Commando\PacketHooker;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\command\lists\cosmetics\DisguiseCommand;
use saru\core\command\lists\cosmetics\UnDisguiseCommand;
use saru\core\command\lists\player\AFKCommand;
use saru\core\command\lists\player\FriendCommand;
use saru\core\command\lists\player\LobbyCommand;
use saru\core\command\lists\player\PingCommand;
use saru\core\command\lists\player\PrivateMessageCommand;
use saru\core\command\lists\player\ProfileCommand;
use saru\core\command\lists\player\SettingsCommand;
use saru\core\command\lists\player\TeamCommand;
use saru\core\command\lists\staff\HostCommand;
use saru\core\command\lists\staff\VanishCommand;
use saru\core\Core;
use saru\core\player\ERank;

final class CommandLoader
{
	public static function loadCommands(Core $plugin) : void
	{
		self::unloadCommands();
		self::hookPacketsAndEvents($plugin);
		self::loadCommandsPermissions();

		$plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
			new AFKCommand($plugin, 'afk', 'Toggle AFK status.'),
			new DisguiseCommand($plugin, 'disguise', 'Disguise as another player.'),
			new FriendCommand($plugin, 'friend', 'Manage friends.'),
			new HostCommand($plugin, 'host', 'Host/manage UHC match.'),
			new LobbyCommand($plugin, 'lobby', 'Teleport to the lobby.'),
			new PingCommand($plugin, 'ping', 'Check your latency.'),
			new PrivateMessageCommand($plugin, 'msg', 'Send a private message.'),
			new ProfileCommand($plugin, 'profile', 'View player profile.'),
			new SettingsCommand($plugin, 'settings', 'Manage your settings.'),
			new TeamCommand($plugin, 'team', 'Manage UHC teams.'),
			new UnDisguiseCommand($plugin, 'undisguise', 'Remove your disguise.'),
			new VanishCommand($plugin, 'vanish', 'Toggle vanish mode.'),
		]);
	}

	private static function hookPacketsAndEvents(Core $plugin) : void
	{
		if (!PacketHooker::isRegistered()) {
			PacketHooker::register($plugin);
		}
		$pluginManager = $plugin->getServer()->getPluginManager();
		$pluginManager->registerEvents(new CommandListener(), $plugin);
	}

	private static function loadCommandsPermissions() : void
	{
		DefaultPermissions::registerCorePermissions();
		foreach (ERank::cases() as $rank) {
			foreach ($rank->getPermissions() as $permission) {
				PermissionManager::getInstance()->addPermission(new Permission($permission));
			}
		}
	}

	private static function unloadCommands() : void
	{
		$commandsToUnload = [
			'ban', 'ban-ip', 'banlist', 'defaultgamemode',
			'difficulty', 'effect', 'enchant', 'clear',
			'kick', 'kill', 'me', 'xp', 'handlers',
			'pardon', 'pardon-ip', 'particle', 'reload',
			'save-all', 'save-off', 'save-on', 'seed',
			'setworldspawn', 'spawnpoint', 'status', 'tell',
			'time', 'title', 'transferserver', 'version',
			'checkperm', 'genplugin', 'extractplugin', 'makeplugin',
			'handlersbyplugin',
		];

		foreach ($commandsToUnload as $command) {
			$cmd = Core::getInstance()->getServer()->getCommandMap()->getCommand($command);
			if ($cmd !== null) {
				$cmd->setLabel('old_' . $command);
				Core::getInstance()->getServer()->getCommandMap()->unregister($cmd);
			}
		}
	}
}
