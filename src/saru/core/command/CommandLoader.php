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
use saru\core\command\cosmetics\DisguiseCommand;
use saru\core\command\cosmetics\UnDisguiseCommand;
use saru\core\command\player\LobbyCommand;
use saru\core\command\player\PingCommand;
use saru\core\command\player\PrivateMessageCommand;
use saru\core\command\player\ProfileCommand;
use saru\core\command\player\SettingsCommand;
use saru\core\command\staff\RankCommand;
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
			new DisguiseCommand($plugin, 'disguise', 'Disguise as another player.'),
			new LobbyCommand($plugin, 'lobby', 'Teleport to the lobby.'),
			new PingCommand($plugin, 'ping', 'Check your latency.'),
			new PrivateMessageCommand($plugin, 'msg', 'Send a private message.'),
			new ProfileCommand($plugin, 'profile', 'View player profile.'),
			new RankCommand($plugin, 'rank', 'Manage player ranks.'),
			new SettingsCommand($plugin, 'settings', 'Manage your settings.'),
			new UnDisguiseCommand($plugin, 'undisguise', 'Remove your disguise.'),
		]);
	}

	private static function hookPacketsAndEvents(Core $plugin) : void
	{
		// SimplePacketHandler is a virion dependency of commando.
		// When running in source (folder-plugin) mode without full
		// virion injection, skip packet hooking gracefully.
		if (class_exists(\muqsit\simplepackethandler\SimplePacketHandler::class)) {
			if (!PacketHooker::isRegistered()) {
				PacketHooker::register($plugin);
			}
		} else {
			$plugin->getLogger()->warning(
				'SimplePacketHandler not found — packet interception disabled. ' .
				'Run "composer require muqsit/simple-packet-handler" in plugins/core to enable.'
			);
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
