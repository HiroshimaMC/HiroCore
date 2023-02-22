<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\FloatArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SlapperScaleCommand extends BaseSubCommand implements IMustIG
{

    public static $setScale = [];

    public function __construct()
    {
        parent::__construct('scale', 'COMMAND_DESCRIPTION_SLAPPER_SCALE');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new FloatArgument("scale"));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        self::$setScale[$sender->getName()] = $args['scale'];
        $sender->sendTranslateMessage('SUCCESS_START_SCALE_SLAPPER', ['scale' => $args['scale']]);
    }
}