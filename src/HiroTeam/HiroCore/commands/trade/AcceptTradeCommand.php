<?php


namespace HiroTeam\HiroCore\commands\trade;

use HiroTeam\HiroCore\api\TradeAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class AcceptTradeCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('tradeaccept', 'COMMAND_DESCRIPTION_ACCEPT_TRADE');
    }

    protected function prepare(): void
    {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if (!TradeAPI::getInstance()->acceptRequest($sender)) {
            $sender->sendTranslateMessage('FAILED_ACCEPT_TRADE');
        }
    }
}