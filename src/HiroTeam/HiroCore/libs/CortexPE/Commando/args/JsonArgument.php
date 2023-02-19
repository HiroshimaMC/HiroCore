<?php

namespace HiroTeam\HiroCore\libs\CortexPE\Commando\args;

use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;

class JsonArgument extends BaseArgument {

	public function getNetworkType(): int {
		return AvailableCommandsPacket::ARG_TYPE_JSON;
	}

	public function getTypeName(): string {
		return "json";
	}

	public function canParse(string $testString, CommandSender $sender): bool {
		return true;
	}

	public function parse(string $argument, CommandSender $sender) {
		return $argument;
	}
}