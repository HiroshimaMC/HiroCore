<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\RawStringArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use pocketmine\command\CommandSender;

class SlapperAddCommandCommand extends BaseSubCommand implements IMustIG
{
    public static array $addCommand = [];

    public function __construct()
    {
        parent::__construct('addcommand', 'COMMAND_DESCRIPTION_SLAPPER_ADD_COMMAND');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new TextArgument("command"));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        self::$addCommand[$sender->getName()] = $args['command'];
        $sender->sendTranslateMessage('SUCCESS_START_ADD_COMMMAND_SLAPPER', ['command' => $args['command']]);
    }
}