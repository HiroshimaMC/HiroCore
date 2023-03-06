<?php

namespace HiroTeam\HiroCore\tasks;

use pocketmine\scheduler\Task;
use HiroTeam\HiroCore\Loader;

abstract class BaseTask extends Task {

	public function __construct() {
		Loader::getInstance()->getScheduler()->scheduleRepeatingTask($this, $this->getTick());
	}

	/**
	 * @return int
	 */
	public abstract function getTick(): int;

    protected function cancel(): void{
        $this->getHandler()->cancel();
    }
}