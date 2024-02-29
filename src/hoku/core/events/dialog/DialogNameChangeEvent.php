<?php

declare(strict_types=1);

namespace hoku\core\events\dialog;

use hoku\core\api\form\types\dialog\Dialog;
use pocketmine\event\Cancellable;
use pocketmine\event\CancellableTrait;

final class DialogNameChangeEvent extends BaseDialogEvent implements Cancellable {
    use CancellableTrait;

    public function __construct(Dialog $dialog, protected string $oldName, protected string $newName) {
        parent::__construct($dialog);
    }

    public function getOldName() : string {
        return $this->oldName;
    }

    public function getNewName() : string {
        return $this->newName;
    }

    public function setNewName(string $newName) : void {
        $this->newName = $newName;
    }
}