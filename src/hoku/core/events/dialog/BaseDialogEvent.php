<?php

declare(strict_types=1);

namespace hoku\core\events\dialog;

use hoku\core\api\form\types\dialog\Dialog;
use hoku\core\events\Event;

abstract class BaseDialogEvent extends Event {

    public function __construct(protected Dialog $dialog){ }

    public function getDialogue() : Dialog {
        return $this->dialog;
    }
}