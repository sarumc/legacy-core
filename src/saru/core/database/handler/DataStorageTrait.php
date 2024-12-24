<?php

declare(strict_types=1);

namespace saru\core\database\handler;

use ErrorException;
use saru\core\Core;
use saru\core\task\ServerTickTask;
use saru\core\utils\ErrorUtils;
use vennv\vapm\Async;
use vennv\vapm\VapmPMMP;

trait DataStorageTrait {
    use StorageHandler;

    /** @var ErrorUtils[] $errorHandlers */
    private static array $errorHandlers = [];

    private static int $period = 30 * 60 * 20; // 30 minutes

    public static function initStorage(Core $plugin, object $dataStorage): void {
        VapmPMMP::init($plugin);

        $fncError = function (int $errno, string $errstr, string $errfile, int $errline) {
            foreach (self::$errorHandlers as $handler) {
                $msg = "[$errno] $errstr in $errfile on line $errline";
                $result = $handler->getCallback()($msg);
                if ($result instanceof \Exception) throw $result;
            }
        };

        set_error_handler($fncError);
        set_exception_handler($fncError);

        self::$errorHandlers[] = new ErrorUtils(function (string|int $msg) use ($plugin): void  {
            new Async(function () use ($msg): void {
                Async::await(self::saveAllAsync());
                throw new ErrorException($msg);
            });
        });

        $plugin->getScheduler()->scheduleRepeatingTask(new ServerTickTask($plugin, $dataStorage), self::$period);
    }

    public static function setPeriod(int $period): void {
        self::$period = $period;
    }

    public static function getPeriod(): int {
        return self::$period;
    }
}