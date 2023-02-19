<?php

namespace HiroTeam\HiroCore\player\instances\faction;

use pocketmine\Server;
use pocketmine\world\Position;

class FHome extends Position {

	/**
	 * @param string $name
	 * @param float|int $x
	 * @param float|int $y
	 * @param float|int $z
	 * @param string $worldName
	 */
	public function __construct(
		private string $name,
		float|int      $x,
		float|int      $y,
		float|int      $z,
		string         $worldName
	) {
		parent::__construct($x, $y, $z, Server::getInstance()->getWorldManager()->getWorldByName($worldName));
	}

	/**
	 * @return string
	 */
	public function getName(): string {
		return $this->name;
	}
}