<?php

namespace HiroTeam\HiroCore\commands\moderation;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class VanishCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("vanish", "COMMAND_DESCRIPTION_VANISH");
		$this->setPermission("mod");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$sender->setVanished(!$sender->isVanished());
		$sender->sendTranslateMessage($sender->isVanished() ? "VANISH_TURN_ON" : "VANISH_TURN_OFF");
	}

	protected function prepare(): void { }
}