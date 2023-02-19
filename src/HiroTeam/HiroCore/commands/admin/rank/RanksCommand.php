<?php

namespace HiroTeam\HiroCore\commands\admin\rank;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\RankAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

class RanksCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("ranks", "COMMAND_DESCRIPTION_RANKS");
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		TranslateAPI::sendTranslatedMessage($sender, "RANKS_LIST", [
			"ranks" => implode("§9, §e", array_map(function (string $name) {
				return ucfirst(strtolower($name));
			}, RankAPI::getRanksNames())),
			"count" => count(RankAPI::getRanksNames())
		]);
	}

	protected function prepare(): void { }
}