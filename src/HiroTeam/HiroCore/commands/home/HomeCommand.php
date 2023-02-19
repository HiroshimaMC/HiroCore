<?php

namespace HiroTeam\HiroCore\commands\home;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\instances\home\Home;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\basics\DelayTeleportTask;

class HomeCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("home", "COMMAND_DESCRIPTION_HOME", ["h"]);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (count($args) > 0) {
			$home = $sender->getHome($args["home"]);
			if (is_null($home)) {
				$sender->sendTranslateMessage("HOME_NOT_FOUND", ["home" => $args["home"]]);
				return;
			}
			new DelayTeleportTask($sender, $home);
			return;
		}

		$sender->sendTranslateMessage("HOME_LISTING", [
			"homes" => implode("§9, §e", array_map(function(Home $home): string {
				return $home->getName();
			}, $sender->getHomes())),
			"count" => count($sender->getHomes())
		]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home", true));
	}
}