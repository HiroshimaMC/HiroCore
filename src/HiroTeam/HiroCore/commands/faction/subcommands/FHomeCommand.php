<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\instances\faction\FHome;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\basics\DelayTeleportTask;

class FHomeCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("home", "COMMAND_DESCRIPTION_F_HOME");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (count($args) > 0) {
			$home = FactionAPI::getHome($sender->getFactionName(), $args["home"]);
			if (is_null($home)) {
				$sender->sendTranslateMessage("FACTION_HOME_NOT_FOUND", ["home" => $args["home"]]);
				return;
			}

			new DelayTeleportTask($sender, $home);
			return;
		}

		$sender->sendTranslateMessage("FACTION_HOME_LISTING", [
			"homes" => implode("§9, §e", array_map(function (FHome $home): string {
				return $home->getName();
			}, FactionAPI::getHomes($sender->getFactionName()))),
			"count" => count(FactionAPI::getHomes($sender->getFactionName()))
		]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home", true));
	}
}