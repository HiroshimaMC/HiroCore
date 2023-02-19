<?php

namespace HiroTeam\HiroCore\commands\money;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class PayCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("pay", "COMMAND_DESCRIPTION_PAY");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        /** @var HiPlayer $sender */
        /** @var BasePlayer $target */
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof BasePlayer) {
            $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }

        $money = intval($args["amount"]);
        if ($money <= 0 or $sender->getName() === $target->getName()) {
            $this->sendUsage();
            return;
        }

        if ($sender->getMoney() < $money) {
            $sender->sendTitle(TranslateAPI::getTranslation($sender->getLang(), "ECONOMY_NOT_ENOUGH_MONEY"));
            return;
        }

        $target->addMoney($money);
        $target->sendTranslateMessage("ECONOMY_RECEIVE_MONEY", ["player" => $sender->getName(), "money" => $money]);

        $sender->reduceMoney($money);
        $sender->sendTranslateMessage("ECONOMY_SEND_MONEY", ["player" => $target->getName(), "money" => $money]);
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TargetArgument("player"));
		$this->registerArgument(1, new IntegerArgument("amount"));
	}

	protected function sendUsage(): void {
		TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_PAY");
	}
}