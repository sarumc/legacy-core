<?php

declare(strict_types=1);

namespace saru\core\command\lists\cosmetics;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use horus\utils\ChatUtils;
use pocketmine\command\args\TargetPlayerArgument;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class DisguiseCommand extends BaseCommand {

	protected function prepare(): void {
		try {
			$this->registerArgument(0, new RawStringArgument("nickname", true));
			$this->registerArgument(1, new TargetPlayerArgument(true));
		} catch (ArgumentOrderException $exception) {
			Server::getInstance()->getLogger()->error($exception->getMessage());
		}

		$this->setPermission(CustomPermissions::DISGUISE_COMMAND->value);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		if (!$sender->hasPermission(CustomPermissions::DISGUISE_COMMAND->value)) {
			$sender->sendErrorMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$nickname = $args["nickname"] ?? $sender->getName();
		$targetName = $args["player"] ?? $sender->getName();

		if (ChatUtils::isBannedWord($nickname)) {
			$sender->sendErrorMessage("CMD_DIGUISE_INVALID_NICKNAME");
			return;
		}

		$target = Network::getOnlinePlayerByPrefix($targetName);
		if (!$target instanceof CustomPlayer) {
			$sender->sendErrorMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
			return;
		}

		if ($nickname !== $sender->getName() && PlayerUtils::isNameOwnedByAnyStaff($nickname)) {
			$sender->sendErrorMessage("CMD_DIGUISE_INVALID_NICKNAME");
			return;
		}

		$sender->setDisplayName($nickname);
		$sender->setNameTag(TextFormat::GRAY . $nickname . TextFormat::RESET);
		$sender->setSkin($target->getSkin());
		$sender->sendSkin(Server::getInstance()->getOnlinePlayers());

		$sender->sendLocalizedMessage("CMD_DISGUISE_SUCCESS");
	}
}