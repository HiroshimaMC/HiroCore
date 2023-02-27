<?php

namespace HiroTeam\HiroCore\commands\admin\chestrefill;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SetChestRefillCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('setchestrefill', 'COMMAND_DESCRIPTION_SET_CHEST_REFILL');
        $this->setPermission('admin');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
       /** @var HiPlayer $sender */
        ChestRefillApi::getInstance()->setOnSetChestRefill($sender);
        $sender->sendTranslateMessage('SUCCESS_ON_SET_CHEST_REFILL');
    }
}