<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\api\FurnaceApi;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FurnaceCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('furnace', 'COMMAND_DESCRIPTION_FURNACE');
        $this->setPermission('furnace.use');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender  */
        $inv = $sender->getInventory();
        $handItem = $inv->getItemInHand();
        $result = FurnaceApi::getFurnaceResult($handItem);
        if ($result){
            $inv->setItemInHand($result);
            $sender->sendTranslateMessage('SUCCESS_FURNACE');
        } else {
            $sender->sendTranslateMessage('FAILED_FURNACE');
        }
    }
}