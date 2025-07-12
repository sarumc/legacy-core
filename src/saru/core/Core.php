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

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandLoader;
use saru\core\database\Database;
use saru\core\database\provider\IProvider;
use saru\core\task\async\UpdateBanwordsTask;

class Core extends PluginBase {
	use SingletonTrait;

    public array $translations = [];

    public static array $banWords = [];
    public static int $banwordsFileSize = 0;

	private ?IProvider $provider;

	public function onLoad() : void {
		self::setInstance($this);
	}

	public function onEnable() : void {
        $this->saveDefaultConfig();

        $this->initDatabase();
        $this->loadTranslations();

        CommandLoader::loadCommands($this);
		$this->getServer()->getPluginManager()->registerEvents(new EventListener(), $this);
        
        $directoryPath = __DIR__ . "/../../../resources/";
        $filePath = $directoryPath . "banwords.txt";
        $this->getLogger()->info("Loading banwords from:" . $filePath);

        self::$banwordsFileSize = file_exists($filePath) ? filesize($filePath) : 0;
        $this->getScheduler()->scheduleRepeatingTask(
            new class($filePath) extends \pocketmine\scheduler\Task {
                private string $path;

                public function __construct(string $path) {
                    $this->path = $path;
                }

                public function onRun(): void {
                    $task = new UpdateBanwordsTask($this->path, Core::$banwordsFileSize);
                    \pocketmine\Server::getInstance()->getAsyncPool()->submitTask($task);
                }
            }, 1728000 // Once every 24 hours (20 ticks/sec * 60 sec * 60 min * 24 hr)
        );

        $this->getLogger()->info(print_r(Core::getBanwords(), true));
    }

    private function loadTranslations(): void {
        $directoryPath = __DIR__ . "/../../../resources/lang/";
        $this->translations = [];

        if (is_dir($directoryPath)) {
            $files = glob($directoryPath . "*.json");
            foreach ($files as $file) {
                $lang = basename($file, ".json");
                $this->translations[$lang] = json_decode(file_get_contents($file), true);
            }
        }
    }

    private function initDatabase() : void {
        try {
            $database = new Database();
            $this->provider = $database->init($this->getConfig());
        } catch (\Exception $e) {
            $this->getLogger()->error($e->getMessage());
        }
    }

    public function getTranslations() : array {
        return $this->translations;
    }

    public static function getBanwords() : array {
        return self::$banWords;
    }

	public function getProvider() : ?IProvider {
		return $this->provider;
	}
}