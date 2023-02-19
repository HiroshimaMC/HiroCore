<?php

namespace HiroTeam\HiroCore\commands\utils;

use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeIds;
use HiroTeam\HiroCore\player\HiPlayer;

class CraftCommand extends BaseCommand implements IMustIG {

	public function __construct() {
		parent::__construct("craft", "COMMAND_DESCRIPTION_CRAFT");
		$this->setPermission("vip");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		/** @var HiPlayer $sender */
		InvMenu::create(InvMenuTypeIds::TYPE_WORKBENCH)->send($sender);
	}

	protected function prepare(): void { }
}