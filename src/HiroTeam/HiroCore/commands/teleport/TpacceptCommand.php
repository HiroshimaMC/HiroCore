<?php

namespace HiroTeam\HiroCore\commands\teleport;

use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class TpacceptCommand extends BaseCommand implements IMustIG
{
    public function __construct() {
        parent::__construct("tpaccept", "COMMAND_DESCRIPTION_TPACCEPT");
    }

    protected function prepare(): void
    {

    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if (TeleportAPI::getInstance()->acceptRequest($sender)){
            $sender->sendTranslateMessage('SUCCESS_TPACCEPT');
        } else {
            $sender->sendTranslateMessage('FAILED_TPACCEPT');
        }
    }
}