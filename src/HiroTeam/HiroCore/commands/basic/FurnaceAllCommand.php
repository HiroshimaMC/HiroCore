<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\api\FurnaceApi;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FurnaceAllCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct('furnaceall', 'COMMAND_DESCRIPTION_FURNACE_ALL');
        $this->setPermission('furnaceall.use');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $inv = $sender->getInventory();
        $count = 0;
        foreach ($inv->getContents() as $index => $item){
            $result = FurnaceApi::getFurnaceResult($item);
            if ($result){
                $inv->setItem($index, $result);
                $count++;
            }
        }
        if ($count !==0){
            $sender->sendTranslateMessage('SUCCESS_FURNACE_ALL');
        } else {
            $sender->sendTranslateMessage('FAILED_FURNACE_ALL');
        }
    }
}