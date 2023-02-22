<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class HealCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('heal', 'COMMAND_DESCRIPTION_HEAL');
        $this->setPermission('heal.use');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $sender->setHealth(20);
        $sender->sendTranslateMessage('SUCCESS_HEAL');
    }
}