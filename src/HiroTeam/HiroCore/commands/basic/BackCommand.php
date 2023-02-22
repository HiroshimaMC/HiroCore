<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class BackCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('back', 'COMMAND_DESCRIPTION_BACK');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer$sender */
        if (isset($sender->lastDeathPosition)){
            $sender->teleport($sender->lastDeathPosition);
            unset($sender->lastDeathPosition);
            $sender->sendTranslateMessage('SUCCESS_BACK');
        } else {
            $sender->sendTranslateMessage('FAILED_BACK');
        }
    }

    protected function prepare(): void
    {
    }
}