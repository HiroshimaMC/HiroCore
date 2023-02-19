<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises;

use pocketmine\world\Position;
use HiroTeam\HiroCore\player\HiPlayer;

abstract class Surprise {

	public function __construct(private string $name, private int $level) { }

	/**
	 * @return string
	 */
	public function getName(): string {
		return $this->name;
	}

	/**
	 * @return int
	 */
	public function getLuckyLevel(): int {
		return $this->level;
	}

	/**
	 * @param HiPlayer $player
	 * @param Position $position
	 */
	public abstract function activate(HiPlayer $player, Position $position): void;
}