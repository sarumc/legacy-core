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

namespace saru\core\events;

use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\Listener;
use pocketmine\item\EnderPearl;
use pocketmine\player\Player;
use saru\core\player\CustomPlayer;

/**
 * Handles custom projectile behaviour.
 *
 * Currently: ender-pearl teleportation in non-Lobby worlds.
 */
final class ProjectileListener implements Listener
{
    public function onProjectileHit(ProjectileHitEvent $event): void
    {
        $projectile = $event->getEntity();
        $entity     = $projectile->getOwningEntity();

        if (!($projectile instanceof EnderPearl) || !($entity instanceof Player)) {
            return;
        }

        // No teleport in the Lobby world
        if ($entity->getWorld()->getDisplayName() === 'Lobby') {
            return;
        }

        $vector = $event->getRayTraceResult()->getHitVector();

        // Use reflection to set position (PMMP internal)
        $setPosition = new \ReflectionMethod($entity, 'setPosition');
        $setPosition->invoke($entity, $vector);

        $location = $entity->getLocation();
        if ($entity instanceof CustomPlayer) {
            $entity->getNetworkSession()->syncMovement(
                $location,
                $location->yaw,
                $location->pitch,
            );
        }
    }
}
