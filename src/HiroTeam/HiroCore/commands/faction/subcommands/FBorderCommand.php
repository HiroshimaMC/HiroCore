<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FBorderCommand extends BaseSubCommand implements IMustIG {

	public function __construct() {
		parent::__construct("border", "COMMAND_DESCRIPTION_F_BORDER");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (isset(FactionAPI::$border[$sender->getName()])) {
			unset(FactionAPI::$border[$sender->getName()]);
			$sender->sendTranslateMessage("FACTION_BORDER_DISABLED");
		} else {
			FactionAPI::$border[$sender->getName()] = true;
			$sender->sendTranslateMessage("FACTION_BORDER_ENABLED");
		}
	}

	protected function prepare(): void { }
}