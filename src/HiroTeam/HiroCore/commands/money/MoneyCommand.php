<?php

namespace HiroTeam\HiroCore\commands\money;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class MoneyCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("money", "COMMAND_DESCRIPTION_MY_MONEY");
	}

	/**
	 * @param CommandSender $sender
	 * @param string $aliasUsed
	 * @param array $args
	 */
	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		if (count($args) >= 1) {
            $target = Server::getInstance()->getPlayerByPrefix($args['player']);
            if (!$target instanceof BasePlayer) {
                $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
                return;
            }

            $sender->sendTranslateMessage("ECONOMY_PLAYER_MONEY", ["player" => $target->getName(), "money" => $target->getMoney()]);
			return;
		}

		$sender->sendTranslateMessage("ECONOMY_MY_MONEY", ["money" => $sender->getMoney()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player", true));
	}

}