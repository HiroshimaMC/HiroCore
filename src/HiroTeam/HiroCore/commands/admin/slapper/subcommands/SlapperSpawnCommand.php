<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\entities\custom\Slapper;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SlapperSpawnCommand extends BaseSubCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('spawn', 'COMMAND_DESCRIPTION_SLAPPER_SPAWN');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TextArgument("name"));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $location = $sender->getLocation();
        $slapper = new Slapper($location, $sender->getSkin(), clone $sender->saveNBT());
        $slapper->setNameTag($args['name']);
        $slapper->setNameTagAlwaysVisible();
        $slapper->spawnToAll();
        $sender->sendTranslateMessage('SUCCESS_SPAWN_SLAPPER');
    }
}