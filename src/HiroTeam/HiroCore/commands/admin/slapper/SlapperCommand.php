<?php

namespace HiroTeam\HiroCore\commands\admin\slapper;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperAddCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperCommandListCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperDelCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperDeleteCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperIdCommandCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperScaleCommand;
use HiroTeam\HiroCore\commands\admin\slapper\subcommands\SlapperSpawnCommand;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;

class SlapperCommand extends BaseCommand implements IMustIG
{
    public function __construct()
    {
        parent::__construct('slapper', 'COMMAND_DESCRIPTION_SLAPPER');
        $this->setPermission('admin');
    }

    protected function prepare(): void
    {
      $this->registerSubCommand(new SlapperAddCommandCommand());
      $this->registerSubCommand(new SlapperDelCommandCommand());
      $this->registerSubCommand(new SlapperDeleteCommand());
      $this->registerSubCommand(new SlapperScaleCommand());
      $this->registerSubCommand(new SlapperSpawnCommand());
      $this->registerSubCommand(new SlapperCommandListCommand());
      $this->registerSubCommand(new SlapperIdCommandCommand());
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        $this->sendUsage();
    }

    protected function sendUsage(): void {
        TranslateAPI::sendTranslatedMessage($this->currentSender, "COMMAND_USAGE_SLAPPER");
    }
}