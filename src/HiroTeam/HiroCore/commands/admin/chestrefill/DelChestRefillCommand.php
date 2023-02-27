<?php

namespace HiroTeam\HiroCore\commands\admin\chestrefill;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class DelChestRefillCommand extends BaseCommand implements IMustIG
{


    public function __construct()
    {
        parent::__construct('delchestrefill', 'COMMAND_DESCRIPTION_DEL_CHEST_REFILL');
        $this->setPermission('admin');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        ChestRefillApi::getInstance()->setOnDelChestRefill($sender);
        $sender->sendTranslateMessage('SUCCESS_ON_DEL_CHEST_REFILL');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }
}