<?php

namespace HiroTeam\HiroCore\commands\home;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class DelHomeCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("delhome", "COMMAND_DESCRIPTION_DEL_HOME", ["delh"]);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$home = $sender->getHome($args["home"]);
		if (is_null($home)) {
			$sender->sendTranslateMessage("HOME_NOT_FOUND", ["home" => $args["home"]]);
			return;
		}

		$sender->delHome($args["home"]);
		$sender->sendTranslateMessage("HOME_SUCCESS_DEL", ["home" => $args["home"]]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home"));
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_DEL_HOME");
	}
}