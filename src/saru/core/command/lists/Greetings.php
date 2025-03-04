<?php

declare(strict_types=1);

namespace saru\core\command\lists;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\player\CustomPlayer;

class Greetings extends Command {

	public function __construct() {
		parent::__construct("greetings", "Greetings command", "/greetings");
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args): void {
		if ($sender instanceof CustomPlayer) {
			$sender->sendMessage("TEST");
		}
	}
}