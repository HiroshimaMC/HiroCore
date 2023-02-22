<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SlapperDeleteCommand extends BaseSubCommand implements IMustIG
{
    public static array $del = [];

    public function __construct()
    {
        parent::__construct('del', 'COMMAND_DESCRIPTION_SLAPPER_DEL');
    }

    protected function prepare(): void
    {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        self::$del[$sender->getName()] = true;
        $sender->sendTranslateMessage('SUCCESS_START_DEL_SLAPPER');
    }
}