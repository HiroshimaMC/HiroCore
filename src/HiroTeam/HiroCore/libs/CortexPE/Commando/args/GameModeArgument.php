<?php

namespace HiroTeam\HiroCore\libs\CortexPE\Commando\args;

use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\types\command\CommandEnum;

class GameModeArgument extends BaseArgument {

	protected const VALUES = ["a", "adventure", "c", "creative", "d", "default", "s", "survival"];

	public function __construct(string $name, bool $optional = false) {
		parent::__construct($name, $optional);
		$this->parameterData->enum = new CommandEnum("", self::VALUES);
	}

	public function getNetworkType(): int {
		// this will be disregarded by PM anyways because this will be considered as a string enum
		return -1;
	}

	public function getTypeName(): string {
		return "GameMode";
	}

	public function parse(string $argument, CommandSender $sender) {
		return $argument;
	}

	public function canParse(string $testString, CommandSender $sender): bool {
		return (bool)preg_match(
			"/^(" . implode("|", array_map("\\strtolower", self::VALUES)) . ")$/iu",
			$testString
		);
	}
}