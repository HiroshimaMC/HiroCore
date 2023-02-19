<?php

namespace HiroTeam\HiroCore\commands\defaults;

use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

class ListCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("list", "COMMAND_DESCRIPTION_LIST");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		$playersNames = array_map(function (Player $player) {
			return $player->getName();
		}, $sender->getServer()->getOnlinePlayers());

		sort($playersNames, SORT_STRING);

		TranslateAPI::sendTranslatedMessage($sender, "UTILS_PLAYERS_LIST", [
			"players" => implode("§9, §e", $playersNames),
			"count" => count($playersNames),
			"max_players" => $sender->getServer()->getMaxPlayers()
		]);
	}

	protected function prepare(): void { }
}