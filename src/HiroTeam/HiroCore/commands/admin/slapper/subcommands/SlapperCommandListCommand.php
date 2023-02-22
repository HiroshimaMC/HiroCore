<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SlapperCommandListCommand extends BaseSubCommand implements IMustIG
{
    public static array $commandsList = [];

    public function __construct()
    {
        parent::__construct('commandlist', 'COMMAND_DESCRIPTION_SLAPPER_COMMANDS_LIST');
    }

    protected function prepare(): void
    {

    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        self::$commandsList[$sender->getName()] = true;
        $sender->sendTranslateMessage('SUCCESS_START_SLAPPER_COMMAND_LIST');
    }
}