<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\commands\faction\require\NotInFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FAcceptCommand extends BaseSubCommand implements IMustIG, NotInFaction {

	public function __construct() {
		parent::__construct("accept", "COMMAND_DESCRIPTION_F_ACCEPT");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$invitation = FactionAPI::getPlayerInvitation($sender);
		if(!$invitation) {
			$sender->sendTranslateMessage("FACTION_NO_INVITATION");
			return;
		}

		if ($invitation["timeout"] < time()) {
			$sender->sendTranslateMessage("FACTION_INVITATION_EXPIRED", ["faction" => $invitation["faction"]]);
			FactionAPI::clearPlayerInvitation($sender);
			return;
		}

		FactionAPI::getFaction($invitation["faction"])->onCompletion(function (?array $faction) use ($sender) {
			if (!$faction) {
				$sender->sendTranslateMessage("FACTION_NO_INVITATION");
				return;
			}

			FactionAPI::acceptInvitation($sender, $faction);
		}, fn() => null);
	}

	protected function prepare(): void { }
}