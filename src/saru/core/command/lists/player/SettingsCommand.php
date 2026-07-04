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

namespace saru\core\command\lists\player;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;

use function implode;
use function in_array;
use function is_array;

final class SettingsCommand extends BaseCommand
{
	private const ALLOWED_KEYS = ['lang', 'toggle_pm', 'toggle_scoreboard', 'toggle_sounds'];

	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new RawStringArgument('key', true));
			$this->registerArgument(1, new RawStringArgument('value', true));
		} catch (ArgumentOrderException $e) {
			Server::getInstance()->getLogger()->error($e->getMessage());
		}
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		$key = $args['key'] ?? '';
		$value = $args['value'] ?? '';

		if ($key === '' || $key === 'list') {
			$this->listSettings($sender);
			return;
		}

		if (!in_array($key, self::ALLOWED_KEYS, true)) {
			$sender->sendErrorMessage('CMD_SETTINGS_INVALID_KEY', [implode(', ', self::ALLOWED_KEYS)]);
			return;
		}

		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}

		$playerId = $sender->getPlayerID();
		if ($playerId === null) {
			return;
		}

		if ($key === 'lang') {
			if ($value === '' || $value === 'list') {
				$sender->sendLocalizedMessage('CMD_SETTINGS_LANG_LIST', [implode(', ', ['en', 'fr', 'es'])]);
				return;
			}
			$sender->setLang($value);
			$sender->sendLocalizedMessage('CMD_SETTINGS_UPDATED', [$key, $value]);
			return;
		}

		$provider->executeChange('player.settings.set', [
			'player_id' => (int) $playerId,
			'key' => $key,
			'value' => $value,
		]);

		$sender->sendLocalizedMessage('CMD_SETTINGS_UPDATED', [$key, $value]);
	}

	private function listSettings(CustomPlayer $player) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$rows = $provider->executeSelect('player.settings.list', ['player_id' => (int) $playerId]);
		$player->sendLocalizedMessage('CMD_SETTINGS_HEADER');
		foreach ($rows as $row) {
			if (!is_array($row)) {
				continue;
			}
			$player->sendMessage('§7' . ($row['key'] ?? '?') . ': §f' . ($row['value'] ?? '?'));
		}
	}
}
