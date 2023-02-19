<?php

namespace HiroTeam\HiroCore\libs\CortexPE\Commando\args;

use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\types\command\CommandEnum;

class EnumArgument extends BaseArgument {

	/** @var array */
	private array $values;

	/** @var string  */
	private string $typeName;

	/**
	 * @param string $name
	 * @param string $typeName
	 * @param array $values
	 * @param bool $optional
	 */
	public function __construct(string $name, string $typeName, array $values = [], bool $optional = false) {
		$this->values = $values;
		$this->typeName = $typeName;

		parent::__construct($name, $optional);
		$this->parameterData->enum = new CommandEnum("", $values);
	}

	public function getNetworkType(): int {
		return -1;
	}

	public function getTypeName(): string {
		return $this->typeName;
	}

	public function parse(string $argument, CommandSender $sender) {
		return $argument;
	}

	public function canParse(string $testString, CommandSender $sender): bool {
		return true;
	}
}