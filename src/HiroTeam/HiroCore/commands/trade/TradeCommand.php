<?php


namespace HiroTeam\HiroCore\commands\trade;

use HiroTeam\HiroCore\api\TradeAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TargetArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\BasePlayer;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class TradeCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('trade', 'COMMAND_DESCRIPTION_TRADE');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $target = Server::getInstance()->getPlayerByPrefix($args['player']);
        if (!$target instanceof BasePlayer) {
            $sender->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $args["player"]]);
            return;
        }
        if ($target === $sender){
            $this->sendUsage();
            return;
        }
        TradeAPI::getInstance()->sendTradeRequest($sender, $target);
        $sender->sendTranslateMessage('SUCCESS_SEND_TRADE_REQUEST', ['player' => $target->getName()]);
        /** @var HiPlayer $target */
        $target->sendTranslateMessage('RECEIVE_TRADE_REQUEST', ['player' => $sender->getName()]);
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TargetArgument('player'));
    }

    protected function sendUsage(): void
    {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_TRADE");
    }
}
