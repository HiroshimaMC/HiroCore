<?php

namespace HiroTeam\HiroCore\commands\money;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class RemoveMoneyCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("removemoney", "COMMAND_DESCRIPTION_REMOVE_MONEY", ["rmmoney"]);
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        /** @var HiPlayer $sender */
        /** @var BasePlayer $target */
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof BasePlayer) {
            TranslateAPI::sendTranslatedMessage($sender, "BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }

        $money = intval($args["amount"]);
        if ($money <= 0) {
            $this->sendUsage();
            return;
        }

        if ($money > $target->getMoney()) $money = $target->getMoney();

        $target->reduceMoney($money);
        $target->sendTranslateMessage("ECONOMY_LOST_MONEY", ["money" => $money, "player" => $sender->getName()]);

        TranslateAPI::sendTranslatedMessage($sender, "ECONOMY_REMOVE_MONEY", ["money" => $money, "player" => $target->getName()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new IntegerArgument("amount"));
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_REMOVE_MONEY");
	}
}