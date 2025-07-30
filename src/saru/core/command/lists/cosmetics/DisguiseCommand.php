<?php

declare(strict_types=1);

namespace saru\core\command\lists\cosmetics;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\args\TargetPlayerArgument;
use CortexPE\Commando\BaseCommand;
use horus\utils\ChatUtils;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

class DisguiseCommand extends BaseCommand {

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("nickname", true));
		$this->registerArgument(1, new TargetPlayerArgument(true));
		$this->setPermission("disguise.command");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender instanceof CustomPlayer) {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
			return;
		}

		if (!$sender->hasPermission("disguise.command")) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		if (!isset($args[0], $args[1])) {
			$this->sendError(BaseCommand::ERR_INSUFFICIENT_ARGUMENTS);
			return;
		}

		$nickname = $args[0];
		$targetName = $args[1];

		if (ChatUtils::isBanword($nickname)) {
			$sender->sendMessage("CMD_DIGUISE_INVALID_NICKNAME");
			return;
		}

		$target = Network::getOnlinePlayerByPrefix($targetName);
		if (!$target instanceof CustomPlayer) {
			$sender->sendMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
			return;
		}

		if ($target->getRank()->isStaff()) {
			$sender->sendMessage("CMD_DIGUISE_INVALID_NICKNAME");
			return;
		}

		$sender->setDisplayName($nickname);
		$sender->setNameTag(TextFormat::GRAY . $nickname . TextFormat::RESET);
		$sender->setSkin($target->getSkin());
		$sender->sendSkin(Server::getInstance()->getOnlinePlayers());

		$sender->sendMessage("CMD_DISGUISE_SUCCESS");
	}
}