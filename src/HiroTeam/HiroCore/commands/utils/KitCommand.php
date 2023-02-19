<?php

namespace HiroTeam\HiroCore\commands\utils;

use HiroTeam\HiroCore\forms\kits\KitForm;
use pocketmine\command\CommandSender;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;

class KitCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("kit","COMMAND_DESCRIPTION_KITS");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if($sender instanceof HiPlayer) new KitForm($sender);
	}

	protected function prepare(): void {

	}
}