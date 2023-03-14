<?php

namespace HiroTeam\HiroCore\commands\utils;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\entities\basic\BoxEntity;
use HiroTeam\HiroCore\player\HiPlayer;

class TestCommand extends Command {

	public function __construct() {
		parent::__construct("box", "Spawn box");
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args) {
		if (!$sender instanceof HiPlayer) return;
		$location = clone $sender->getLocation();
		$location->y += 20;
		(new BoxEntity($location, null, false))->spawnToAll();
	}
}