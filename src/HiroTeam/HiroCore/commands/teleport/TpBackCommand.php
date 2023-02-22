<?php

namespace HiroTeam\HiroCore\commands\teleport;

use HiroTeam\HiroCore\api\TeleportAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class TpBackCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('tpback', 'COMMAND_DESCRIPTION_TP_BACK');
    }

    protected function prepare(): void
    {

    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if(TeleportAPI::getInstance()->teleportToLastPosition($sender)){
            $sender->sendTranslateMessage('SUCCESS_TP_BACK');
        } else {
            $sender->sendTranslateMessage('FAILED_TP_BACK');
        }
    }
}