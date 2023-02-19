<?php

namespace HiroTeam\HiroCore\commands\admin;

use HiroTeam\HiroCore\HiroCoreMain;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;

class ClearLag extends BaseCommand {

	public function __construct() {
		parent::__construct("clearlag", "COMMAND_DESCRIPTION_CLEARLAG");
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		HiroCoreMain::getInstance()->clearLag();
	}

	protected function prepare(): void { }
}