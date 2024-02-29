<?php

declare(strict_types=1);

namespace hoku\core\api\discord;

use hoku\core\api\discord\tasks\SendWebHookTask;
use hoku\core\api\discord\types\Embed;
use hoku\core\api\discord\types\Message;
use hoku\core\Core;

final class Discord {

    protected string $url;

    public function __construct(string $url) {
        $this->url = $url;
    }

    public function isValidUrl() : bool {
        return filter_var($this->url, FILTER_VALIDATE_URL) !== false;
    }

    public function sendWebHook(Message|Embed $data) : void {
        if($this->isValidUrl()) {
            Core::getInstance()->getServer()->getAsyncPool()->submitTask(new SendWebHookTask($this->url, $data));
        } else Core::getInstance()->getLogger()->warning("Invalid webhook url : " . $this->url);
    }
}