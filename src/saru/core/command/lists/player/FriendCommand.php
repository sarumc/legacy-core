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
use function is_array;

final class FriendCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new RawStringArgument('action', true));
			$this->registerArgument(1, new RawStringArgument('target', true));
		} catch (ArgumentOrderException $e) {
			Server::getInstance()->getLogger()->error($e->getMessage());
		}
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		$action = $args['action'] ?? 'list';
		$targetName = $args['target'] ?? '';

		match ($action) {
			'add' => $this->addFriend($sender, $targetName),
			'remove' => $this->removeFriend($sender, $targetName),
			'accept' => $this->accept($sender, $targetName),
			'deny' => $this->deny($sender, $targetName),
			'list' => $this->listFriends($sender),
			default => $sender->sendErrorMessage('CMD_FRIEND_USAGE'),
		};
	}

	private function addFriend(CustomPlayer $player, string $name) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$rows = $provider->executeSelect('player.offline', ['name' => $name]);
		if (empty($rows)) {
			$player->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
			return;
		}

		$targetId = (int) ($rows[0]['player_id'] ?? 0);
		if ($targetId === (int) $playerId) {
			$player->sendErrorMessage('CMD_FRIEND_SELF');
			return;
		}

		$provider->executeInsert('player.friend.request.send', [
			'sender_id' => (int) $playerId,
			'receiver_id' => $targetId,
		]);
		$player->sendLocalizedMessage('CMD_FRIEND_REQUEST_SENT', [$name]);
	}

	private function removeFriend(CustomPlayer $player, string $name) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$rows = $provider->executeSelect('player.offline', ['name' => $name]);
		if (empty($rows)) {
			return;
		}

		$friendId = (int) ($rows[0]['player_id'] ?? 0);
		$provider->executeChange('player.friend.remove', [
			'player_id' => (int) $playerId,
			'friend_id' => $friendId,
		]);
		$player->sendLocalizedMessage('CMD_FRIEND_REMOVED', [$name]);
	}

	private function accept(CustomPlayer $player, string $name) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$rows = $provider->executeSelect('player.offline', ['name' => $name]);
		if (empty($rows)) {
			return;
		}

		$senderId = (int) ($rows[0]['player_id'] ?? 0);
		$provider->executeChange('player.friend.request.accept', [
			'sender_id' => $senderId,
			'receiver_id' => (int) $playerId,
		]);
		$player->sendLocalizedMessage('CMD_FRIEND_ACCEPTED', [$name]);
	}

	private function deny(CustomPlayer $player, string $name) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$rows = $provider->executeSelect('player.offline', ['name' => $name]);
		if (empty($rows)) {
			return;
		}

		$senderId = (int) ($rows[0]['player_id'] ?? 0);
		$provider->executeChange('player.friend.request.deny', [
			'sender_id' => $senderId,
			'receiver_id' => (int) $playerId,
		]);
		$player->sendLocalizedMessage('CMD_FRIEND_DENIED', [$name]);
	}

	private function listFriends(CustomPlayer $player) : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}
		$playerId = $player->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$friends = $provider->executeSelect('player.friend.select', ['player_id' => (int) $playerId]);
		if (empty($friends)) {
			$player->sendErrorMessage('CMD_FRIEND_NONE');
			return;
		}

		$names = [];
		foreach ($friends as $f) {
			$names[] = is_array($f) ? ($f['name'] ?? $f['friend_name'] ?? '?') : '?';
		}
		$player->sendLocalizedMessage('CMD_FRIEND_LIST', [implode('§7, §a', $names)]);
	}
}
