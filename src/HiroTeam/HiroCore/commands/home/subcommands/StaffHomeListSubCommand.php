<?php

namespace HiroTeam\HiroCore\commands\home\subcommands;

use HiroTeam\HiroCore\api\HomeAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\player\instances\home\Home;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class StaffHomeListSubCommand extends BaseSubCommand {

	public function __construct() {
		parent::__construct("list");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		$target = Server::getInstance()->getPlayerByPrefix($args["player"]);
		if (!$target instanceof HiPlayer) {
			HomeAPI::getPlayerHomes($args["player"], function (array $homes) use ($sender, $args) {
				/** @var Home[] $homes */
				$sender->sendTranslateMessage("HOME_PLAYER_LISTING", [
					"homes" => implode(", ", array_map(function (Home $home): string {
						return $home->getName();
					}, $homes)),
					"count" => count($homes),
					"player" => $args["player"]
				]);
			});
			return;
		}

		$sender->sendTranslateMessage("HOME_PLAYER_LISTING", [
			"homes" => implode("§9, §e", array_map(function (Home $home): string {
				return $home->getName();
			}, $target->getHomes())),
			"count" => count($target->getHomes()),
			"player" => $target->getName()
		]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
	}
}