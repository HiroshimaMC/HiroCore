<?php

namespace HiroTeam\HiroCore\commands\home\subcommands;

use HiroTeam\HiroCore\api\HomeAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\player\instances\home\Home;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class StaffHomeTpSubCommand extends BaseSubCommand {

	public function __construct() {
		parent::__construct("teleport", "", ["tp"]);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$target = Server::getInstance()->getPlayerByPrefix($args["player"]);
		if (!$target instanceof HiPlayer) {
			HomeAPI::getPlayerHome($args["player"], $args["home"], function (?Home $home) use ($sender, $args) {
				if (is_null($home)) {
					$sender->sendTranslateMessage("HOME_PLAYER_NOT_FOUND", ["home" => $args["home"], "player" => $args["player"]]);
					return;
				}

				$sender->teleport($home);
				$sender->sendTranslateMessage("HOME_PLAYER_SUCCESS_TP", ["home" => $args["home"], "player" => $args["player"]]);
			});
			return;
		}

		$home = $target->getHome($args["home"]);
		if (is_null($home)) {
			$sender->sendTranslateMessage("HOME_PLAYER_NOT_FOUND", ["home" => $args["home"], "player" => $target->getName()]);
			return;
		}

		$sender->teleport($home);
		$sender->sendTranslateMessage("HOME_PLAYER_SUCCESS_TP", ["home" => $home->getName(), "player" => $target->getName()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new RawStringArgument("home"));
	}
}