<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use pocketmine\command\CommandSender;

class SlapperIdCommandCommand extends BaseSubCommand implements IMustIG
{
    public static array $getId = [];

    public function __construct()
    {
        parent::__construct('id', 'COMMAND_DESCRIPTION_SLAPPER_ID');
    }

    protected function prepare(): void
    {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        self::$getId[$sender->getName()] = true;
        $sender->sendTranslateMessage('SUCCESS_START_SLAPPER_ID');
    }
}