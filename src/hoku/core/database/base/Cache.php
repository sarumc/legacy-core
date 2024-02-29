<?php

declare(strict_types=1);

namespace hoku\core\database\base;

use hoku\core\Core;

final class Cache {
    private static self $instance;
    protected Core $core;

    # MySQLi arrays
    /**
     * @var array
     */
    public array $gambler = [];
    public array $cosmetics = [];

    public array $ban = [];
    public array $mute = [];

    public function __construct(Core $core) {
        self::$instance = $this;
        $this->core = $core;
    }

    public static function getInstance() : self {
        return self::$instance;
    }
}