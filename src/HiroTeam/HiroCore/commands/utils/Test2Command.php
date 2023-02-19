<?php

namespace HiroTeam\HiroCore\commands\utils;

use JsonException;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\entities\basic\StrategicTNT;
use HiroTeam\HiroCore\player\HiPlayer;

class Test2Command extends Command {

	public function __construct() {
		parent::__construct("strategictnt", "Spawn Strategic TNT");
	}

	/**
	 * @throws JsonException
	 */
	public function execute(CommandSender $sender, string $commandLabel, array $args) {
		if (!$sender instanceof HiPlayer) return;
		$location = clone $sender->getLocation();
		$location->y += 10;
		(new StrategicTNT($location))->spawnToAll();
	}
}