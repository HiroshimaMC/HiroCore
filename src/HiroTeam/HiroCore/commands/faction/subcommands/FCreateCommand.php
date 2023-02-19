<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\NotInFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FCreateCommand extends BaseSubCommand implements NotInFaction, IMustIG {

	public function __construct() {
		parent::__construct("create", "COMMAND_DESCRIPTION_F_CREATE");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (strlen($args["faction"]) > 14) {
			$sender->sendTranslateMessage("FACTION_NAME_TOO_LONG");
			return;
		}

		FactionAPI::createFaction($sender, $args["faction"]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("faction"));
	}
}