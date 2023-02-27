<?php

namespace HiroTeam\HiroCore\tasks;

use pocketmine\scheduler\Task;
use HiroTeam\HiroCore\Loader;

abstract class BaseDelayedTask extends Task {

	public function __construct() {
		Loader::getInstance()->getScheduler()->scheduleDelayedRepeatingTask($this, $this->getTick(), $this->getTick());
	}

	/**
	 * @return int
	 */
	public abstract function getTick(): int;
}