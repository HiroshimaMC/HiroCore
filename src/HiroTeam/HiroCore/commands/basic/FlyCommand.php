<?php

namespace HiroTeam\HiroCore\commands\basic;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class FlyCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('fly', 'COMMAND_DESCRIPTION_FLY');
        $this->setPermission('fly.use');
    }

    protected function prepare(): void
    {
        // TODO: Implement prepare() method.
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
       /** @var HiPlayer $sender */
        if(!$sender->getAllowFlight()){
            $sender->setAllowFlight(true);
            $sender->setFlying(true);
           $sender->sendTranslateMessage('ENABLE_FLY');
        }else{
            $sender->setAllowFlight(false);
            $sender->setFlying(false);
            $sender->sendTranslateMessage('DISABLE_FLY');
        }
    }
}