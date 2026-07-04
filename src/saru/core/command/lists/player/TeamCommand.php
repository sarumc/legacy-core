<?php

declare(strict_types=1);

namespace saru\core\command\lists\player;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\player\CustomPlayer;

use function count;

final class TeamCommand extends BaseCommand
{
    private static array $teams = [];

    public static function getTeam(string $playerUUID): ?string
    {
        foreach (self::$teams as $teamName => $members) {
            if (isset($members[$playerUUID])) {
                return $teamName;
            }
        }
        return null;
    }

    public static function getTeamMembers(string $teamName): array
    {
        return self::$teams[$teamName] ?? [];
    }

    public static function removeFromTeam(string $playerUUID): void
    {
        foreach (self::$teams as $teamName => $members) {
            if (isset($members[$playerUUID])) {
                unset(self::$teams[$teamName][$playerUUID]);
                if (count(self::$teams[$teamName]) === 0) {
                    unset(self::$teams[$teamName]);
                }
                return;
            }
        }
    }

    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new RawStringArgument('action', true));
            $this->registerArgument(1, new RawStringArgument('arg', true));
        } catch (ArgumentOrderException $e) {
            Server::getInstance()->getLogger()->error($e->getMessage());
        }
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }

        $action = $args['action'] ?? 'list';
        $arg    = $args['arg'] ?? '';

        match ($action) {
            'create' => $this->createTeam($sender, $arg),
            'join'   => $this->joinTeam($sender, $arg),
            'leave'  => $this->leaveTeam($sender),
            'invite' => $this->inviteToTeam($sender, $arg),
            'kick'   => $this->kickFromTeam($sender, $arg),
            'list'   => $this->listTeam($sender),
            default  => $sender->sendErrorMessage('CMD_TEAM_USAGE'),
        };
    }

    private function createTeam(CustomPlayer $player, string $name): void
    {
        if ($name === '') {
            $player->sendErrorMessage('CMD_TEAM_USAGE');
            return;
        }
        if (isset(self::$teams[$name])) {
            $player->sendErrorMessage('CMD_TEAM_EXISTS');
            return;
        }
        if (self::getTeam($player->getUUID()) !== null) {
            $player->sendErrorMessage('CMD_TEAM_ALREADY_IN');
            return;
        }

        self::$teams[$name] = [$player->getUUID() => $player->getDisplayName()];
        $player->sendLocalizedMessage('CMD_TEAM_CREATED', params: [$name]);
    }

    private function joinTeam(CustomPlayer $player, string $name): void
    {
        if (!isset(self::$teams[$name])) {
            $player->sendErrorMessage('CMD_TEAM_NOT_FOUND');
            return;
        }
        if (self::getTeam($player->getUUID()) !== null) {
            $player->sendErrorMessage('CMD_TEAM_ALREADY_IN');
            return;
        }

        self::$teams[$name][$player->getUUID()] = $player->getDisplayName();
        $this->broadcastToTeam($name, 'CMD_TEAM_JOINED', [$player->getDisplayName()]);
    }

    private function leaveTeam(CustomPlayer $player): void
    {
        $teamName = self::getTeam($player->getUUID());
        if ($teamName === null) {
            $player->sendErrorMessage('CMD_TEAM_NOT_IN');
            return;
        }

        unset(self::$teams[$teamName][$player->getUUID()]);
        if (count(self::$teams[$teamName]) === 0) {
            unset(self::$teams[$teamName]);
        }

        $player->sendLocalizedMessage('CMD_TEAM_LEFT', params: [$teamName]);
        $this->broadcastToTeam($teamName, 'CMD_TEAM_LEFT', [$player->getDisplayName()]);
    }

    private function inviteToTeam(CustomPlayer $player, string $targetName): void
    {
        $teamName = self::getTeam($player->getUUID());
        if ($teamName === null) {
            $player->sendErrorMessage('CMD_TEAM_NOT_IN');
            return;
        }

        $target = Server::getInstance()->getPlayerExact($targetName);
        if (!($target instanceof CustomPlayer)) {
            $player->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
            return;
        }

        $target->sendLocalizedMessage('CMD_TEAM_INVITED', [$player->getDisplayName(), $teamName]);
        $player->sendLocalizedMessage('CMD_TEAM_INVITE_SENT', [$target->getDisplayName()]);
    }

    private function kickFromTeam(CustomPlayer $player, string $targetName): void
    {
        $teamName = self::getTeam($player->getUUID());
        if ($teamName === null) {
            return;
        }

        $target = Server::getInstance()->getPlayerExact($targetName);
        if (!($target instanceof CustomPlayer)) {
            return;
        }

        if (self::getTeam($target->getUUID()) !== $teamName) {
            return;
        }

        unset(self::$teams[$teamName][$target->getUUID()]);
        $target->sendErrorMessage('CMD_TEAM_KICKED');
        $this->broadcastToTeam($teamName, 'CMD_TEAM_LEFT', [$target->getDisplayName()]);
    }

    private function listTeam(CustomPlayer $player): void
    {
        $teamName = self::getTeam($player->getUUID());
        if ($teamName === null) {
            $player->sendErrorMessage('CMD_TEAM_NOT_IN');
            return;
        }

        $members = self::$teams[$teamName] ?? [];
        $player->sendLocalizedMessage('CMD_TEAM_LIST_HEADER', params: [$teamName, (string) count($members)]);
        foreach ($members as $name) {
            $player->sendMessage(TextFormat::GRAY . ' - ' . TextFormat::GREEN . $name);
        }
    }

    private function broadcastToTeam(string $teamName, string $key, array $params = []): void
    {
        foreach ((self::$teams[$teamName] ?? []) as $memberUUID => $memberName) {
            $member = Server::getInstance()->getPlayerByRawUUID($memberUUID);
            if ($member instanceof CustomPlayer) {
                $member->sendLocalizedMessage($key, params: $params);
            }
        }
    }
}
