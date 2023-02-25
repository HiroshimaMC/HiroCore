<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FDelHomeCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("delhome", "COMMAND_DESCRIPTION_F_DEL_HOME");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
			return;
		}

		$home = FactionAPI::getHome($sender->getFactionName(), $args["home"]);
		if (is_null($home)) {
			$sender->sendTranslateMessage("FACTION_HOME_NOT_FOUND", ["home" => $args["home"]]);
			return;
		}

		FactionAPI::deleteHome($sender->getFactionName(), $home->getName());
		$sender->sendTranslateMessage("FACTION_HOME_DELETED", ["home" => $home->getName()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home"));
	}
}