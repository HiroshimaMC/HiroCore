<?php

namespace HiroTeam\HiroCore\commands\warp;

use HiroTeam\HiroCore\api\WarpAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class DelWarpCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('delwarp', 'COMMAND_DESCRIPTION_DEL_WARP');
        $this->setPermission('admin');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        if (WarpAPI::getInstance()->delWarpByName($args['warp'])){
            $sender->sendTranslateMessage('SUCCESS_DEL_WARP', ['warp' => $args['warp']]);
        } else {
            $sender->sendTranslateMessage('WARP_NOT_EXIST', ['warp' => $args['warp']]);
        }
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new RawStringArgument('warp'));
    }
}