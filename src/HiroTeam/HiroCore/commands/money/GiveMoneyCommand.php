<?php

namespace HiroTeam\HiroCore\commands\money;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class GiveMoneyCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("givemoney", "COMMAND_DESCRIPTION_GIVE_MONEY");
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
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

        $target->addMoney($money);
        $target->sendTranslateMessage("ECONOMY_RECEIVE_MONEY", ["money" => $money, "player" => $sender->getName()]);

        TranslateAPI::sendTranslatedMessage($sender, "ECONOMY_ADD_MONEY", ["money" => $money, "player" => $target->getName()]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new IntegerArgument("amount"));
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_GIVE_MONEY");
	}
}