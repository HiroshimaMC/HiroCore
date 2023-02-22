<?php

namespace HiroTeam\HiroCore\commands\warp;

use HiroTeam\HiroCore\api\WarpAPI;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\basics\DelayTeleportTask;
use pocketmine\command\CommandSender;

class WarpCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('warp', 'COMMAND_DESCRIPTION_WARP');
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $warpAPI = WarpAPI::getInstance();
        if (!isset($args['warp'])) {
            $sender->sendTranslateMessage('WARP_LIST', ['warps' => implode(', ', $warpAPI->getAllWarpsName())]);
        } else {
            $warpLocation = $warpAPI->getWarpPositionByName($args['warp']);
            if ($warpLocation){
                $sender->sendTranslateMessage('TELEPORT_WARP', ['warp' => $args['warp']]);
                new DelayTeleportTask($sender, $warpLocation);
            } else {
                $sender->sendTranslateMessage('WARP_NOT_EXIST', ['warp' => $args['warp']]);
            }
        }
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new RawStringArgument('warp', true));
    }
}