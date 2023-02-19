<?php

namespace HiroTeam\HiroCore\commands\home;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\commands\home\subcommands\StaffHomeDelSubCommand;
use HiroTeam\HiroCore\commands\home\subcommands\StaffHomeListSubCommand;
use HiroTeam\HiroCore\commands\home\subcommands\StaffHomeTpSubCommand;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

class StaffHomeCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("staffhome", "COMMAND_DESCRIPTION_STAFF_HOME", ["staffh"]);
		$this->setPermission("mod");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void { }

	protected function prepare(): void {
		$this->registerSubCommand(new StaffHomeDelSubCommand());
		$this->registerSubCommand(new StaffHomeListSubCommand());
		$this->registerSubCommand(new StaffHomeTpSubCommand());
	}
}