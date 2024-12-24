<?php

declare(strict_types=1);

namespace saru\core\task;

use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\Task;
use saru\core\Core;
use saru\core\database\DataStorage;
use saru\core\database\handler\DataStorageTrait;
use vennv\vapm\Async;

final class ServerTickTask extends Task {

    private ?Async $promise = null;

    public function __construct(
        private readonly Core $plugin,
        private readonly object $dataStorage
    ) {}

    public function onRun(): void {
        if ($this->promise === null) {
            $reflection = new \ReflectionClass($this->plugin);
            $traitsCore = $reflection->getTraits();

            $reflection = new \ReflectionClass($this->dataStorage);
            $traitsDataStorage = $reflection->getTraits();

            $plugin = null;
            if (isset($traitsCore[DataStorageTrait::class])) {
                $plugin = $this->plugin;

            } elseif (isset($traitsDataStorage[DataStorageTrait::class])) {
                $plugin = $this->dataStorage;
            }

            if ($plugin === null) return;
            $this->promise = new Async(function () use ($plugin): void {
                /** @var DataStorageTrait|PluginBase $plugin */
                Async::await($plugin::saveAllAsync());
                $this->promise = null;
            });
        }
    }

    public function getPromise(): ?Async {
        return $this->promise;
    }

    public function getPlugin(): Core {
        return $this->plugin;
    }

    public function getDataStorage(): object {
        return $this->dataStorage;
    }
}