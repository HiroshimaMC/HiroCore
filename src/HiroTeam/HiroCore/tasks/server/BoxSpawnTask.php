<?php

namespace HiroTeam\HiroCore\tasks\server;

use pocketmine\utils\Config;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\tasks\BaseTask;

class BoxSpawnTask extends BaseTask {

	private Config $config;

	public function __construct() {
		$this->config = new Config(Loader::getInstance()->getDataFolder() . "box.yml");
		parent::__construct();
	}

	public function onRun(): void {
		// TODO: Implement onRun() method.
	}

	public function getTick(): int {
		return (int)$this->config->get("task_timer") * 20;
	}
}