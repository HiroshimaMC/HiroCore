<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\world\Explosion;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class ExplosionSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Explosion", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$explosion = new Explosion($position, 2);
		$explosion->explodeA();
		$explosion->explodeB();
	}
}