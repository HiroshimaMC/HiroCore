<?php

namespace HiroTeam\HiroCore\commands\defaults;

use pocketmine\command\CommandSender;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use HiroTeam\HiroCore\libs\CortexPE\Commando\args\TextArgument;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use pocketmine\Server;

class SayCommand extends BaseCommand {

	public function __construct() {
		parent::__construct("say", "COMMAND_DESCRIPTION_SAY");
		$this->setPermission("admin");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if(!$this->testPermission($sender)){
			return;
		}

		if(count($args) === 0){
			throw new InvalidCommandSyntaxException();
		}

        Server::getInstance()->broadcastMessage("§9[§e§lAnnonce§r§9] §e" . implode(" ", $args));
	}

	protected function prepare(): void {
		$this->registerArgument(0, new TextArgument("message"));
	}
}