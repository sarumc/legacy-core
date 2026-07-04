<?php

declare(strict_types=1);

namespace saru\core\command\lists\staff;

use CortexPE\Commando\args\IntegerArgument;
use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\Position;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

final class HostCommand extends BaseCommand
{
    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new RawStringArgument('action', true));
            $this->registerArgument(1, new IntegerArgument('value', true));
        } catch (ArgumentOrderException $e) {
            Server::getInstance()->getLogger()->error($e->getMessage());
        }
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }
        if (!$sender->getRank()->isStaff()) {
            $sender->sendErrorMessage('CMD_DEFAULT_MISSING_PERMISSION');
            return;
        }

        $action = $args['action'] ?? 'help';
        $value  = (int) ($args['value'] ?? 0);

        match ($action) {
            'start'  => $this->startGame($sender),
            'scatter' => $this->scatterPlayers($sender),
            'heal'   => $this->healAll($sender),
            'border' => $this->setBorder($sender, $value),
            'stop'   => $this->stopGame($sender),
            default  => $this->showHelp($sender),
        };
    }

    private function startGame(CustomPlayer $host): void
    {
        Network::broadcastLocalized('CMD_HOST_STARTED', [$host->getDisplayName()]);
        foreach (Network::getOnlinePlayers() as $player) {
            $player->setFood(20);
            $player->setHealth($player->getMaxHealth());
        }
    }

    private function scatterPlayers(CustomPlayer $host): void
    {
        $world = $host->getWorld();
        $center = $host->getPosition();

        Network::broadcastLocalized('CMD_HOST_SCATTERING');
        $i = 0;
        foreach (Network::getOnlinePlayers() as $player) {
            for ($attempt = 0; $attempt < 10; $attempt++) {
                $x = $center->getFloorX() + mt_rand(-500, 500);
                $z = $center->getFloorZ() + mt_rand(-500, 500);
                $y = $world->getHighestBlockAt($x, $z);

                $blockBelow = $world->getBlockAt($x, $y, $z);
                // Skip lava, void holes, and deep water
                if ($y <= 0 || $blockBelow->getTypeId() === \pocketmine\block\BlockTypeIds::LAVA
                    || $blockBelow->getTypeId() === \pocketmine\block\BlockTypeIds::FLOWING_LAVA) {
                    continue;
                }

                $player->teleport(new Position($x, $y + 1, $z, $world));
                $i++;
                continue 2;
            }
        }
        $host->sendLocalizedMessage('CMD_HOST_SCATTERED', [(string) $i]);
    }

    private function healAll(CustomPlayer $host): void
    {
        foreach (Network::getOnlinePlayers() as $player) {
            $player->setHealth($player->getMaxHealth());
            $player->setFood(20);
        }
        Network::broadcastLocalized('CMD_HOST_HEALED');
    }

    private function setBorder(CustomPlayer $host, int $size): void
    {
        if ($size <= 0) {
            return;
        }

        $world = $host->getWorld();
        $center = $host->getPosition();
        $half = (int) ($size / 2);

        // Build border walls
        $minX = $center->getFloorX() - $half;
        $maxX = $center->getFloorX() + $half;
        $minZ = $center->getFloorZ() - $half;
        $maxZ = $center->getFloorZ() + $half;
        $baseY = $world->getHighestBlockAt($center->getFloorX(), $center->getFloorZ());

        $barrier = \pocketmine\block\VanillaBlocks::BARRIER();
        for ($y = $baseY; $y <= $baseY + 5; $y++) {
            for ($x = $minX; $x <= $maxX; $x++) {
                $world->setBlockAt($x, $y, $minZ, $barrier);
                $world->setBlockAt($x, $y, $maxZ, $barrier);
            }
            for ($z = $minZ; $z <= $maxZ; $z++) {
                $world->setBlockAt($minX, $y, $z, $barrier);
                $world->setBlockAt($maxX, $y, $z, $barrier);
            }
        }

        Network::broadcastLocalized('CMD_HOST_BORDER', [(string) $size]);
    }

    private function stopGame(CustomPlayer $host): void
    {
        Network::broadcastLocalized('CMD_HOST_STOPPED');
        foreach (Network::getOnlinePlayers() as $player) {
            $player->sendToDefaultWorld();
        }
    }

    private function showHelp(CustomPlayer $host): void
    {
        $host->sendMessage('§e/host start §7- Start UHC match');
        $host->sendMessage('§e/host scatter §7- Scatter all players');
        $host->sendMessage('§e/host heal §7- Heal all players');
        $host->sendMessage('§e/host border <size> §7- Set world border');
        $host->sendMessage('§e/host stop §7- Stop match, send to lobby');
    }
}
