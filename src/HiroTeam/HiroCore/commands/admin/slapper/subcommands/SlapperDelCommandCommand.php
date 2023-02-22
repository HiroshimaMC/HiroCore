<?php

namespace HiroTeam\HiroCore\commands\admin\slapper\subcommands;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\IntegerArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseSubCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\command\CommandSender;

class SlapperDelCommandCommand extends BaseSubCommand implements IMustIG
{

    public static array $delCommand = [];

    public function __construct()
    {
        parent::__construct('delcommand', 'COMMAND_DESCRIPTION_SLAPPER_DEL_COMMAND');
    }

    protected function prepare(): void
    {
        $this->registerArgument(0, new IntegerArgument("command_number"));
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        self::$delCommand[$sender->getName()] = $args['command_number'];
        $sender->sendTranslateMessage('SUCCESS_START_DEL_SLAPPER_COMMAND', ['number' => $args['command_number']]);
    }
}