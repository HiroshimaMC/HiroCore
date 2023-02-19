<?php

namespace HiroTeam\HiroCore\listeners;

use pocketmine\event\Listener;
use HiroTeam\HiroCore\Loader;

abstract class PluginListener implements Listener {

	public function __construct() {
		Loader::getInstance()->getServer()->getPluginManager()->registerEvents($this, Loader::getInstance());
	}
}