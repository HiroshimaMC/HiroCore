<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FLeaveCommand extends BaseSubCommand implements IMustIG, InFaction {

	public function __construct() {
		parent::__construct("leave", "COMMAND_DESCRIPTION_F_LEAVE");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() === FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_CANNOT_LEAVE_LEADER");
			return;
		}

		$sender->sendTranslateMessage("FACTION_SUCCESS_LEAVE", ["faction" => $sender->getFactionName()]);
		FactionAPI::leaveFaction($sender);
	}

	protected function prepare(): void { }
}