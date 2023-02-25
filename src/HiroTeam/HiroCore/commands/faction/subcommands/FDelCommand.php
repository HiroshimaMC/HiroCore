<?php

namespace HiroTeam\HiroCore\commands\faction\subcommands;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\commands\faction\require\InFaction;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class FDelCommand extends BaseSubCommand implements InFaction, IMustIG {

	public function __construct() {
		parent::__construct("del", "COMMAND_DESCRIPTION_F_DEL");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if ($sender->getFactionRank() !== FactionAPI::RANK_LEADER) {
			$sender->sendTranslateMessage("FACTION_MUST_BE_LEADER");
			return;
		}

		FactionAPI::getFactionMembers($sender->getFactionName())->onCompletion(function (?array $players) use ($sender) {
			$players = $players ?? [];
			foreach ($players as $player) {
				$target = Server::getInstance()->getPlayerExact($player["username"]);
				if (!$target instanceof HiPlayer) continue;
				if ($target->getName() === $sender->getName()) continue;

				$target->sendTranslateMessage("FACTION_DELETED_BY_OWNER");
				$target->setFactionName(null);
				$target->setFactionRank(null);
				RankAPI::updatePlayerNametag($target);
			}
		}, fn() => null);
		FactionAPI::deleteFaction($sender->getFactionName());
		$sender->setFactionName(null);
		$sender->setFactionRank(null);
		RankAPI::updatePlayerNametag($sender);

		$sender->sendTranslateMessage("FACTION_DELETED_BY_YOU");
	}

	protected function prepare(): void { }
}