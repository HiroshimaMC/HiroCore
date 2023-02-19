<?php

namespace HiroTeam\HiroCore\commands\home;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Format;

class SetHomeCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("sethome", "COMMAND_DESCRIPTION_SET_HOME", ["seth"]);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$home = $sender->getHome($args["home"]);
		if (!is_null($home)) {
			$sender->sendTranslateMessage("HOME_ALREADY_EXIST", ["home" => $args["home"]]);
			return;
		}

		$homeName = Format::clean($args["home"]);
		if (strlen($homeName) === 0) {
			$this->sendUsage();
			return;
		}

		if ($sender->getRank()->getHomesLimit() && count($sender->getHomes()) >= $sender->getRank()->getHomesLimit()) {
			$sender->sendTranslateMessage("HOME_LIMIT_REACHED", ["limit" => $sender->getRank()->getHomesLimit()]);
			return;
		}

		$sender->addHome($homeName);
		$sender->sendTranslateMessage("HOME_SUCCESS_SET", ["home" => $homeName]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new RawStringArgument("home"));
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_SET_HOME");
	}
}