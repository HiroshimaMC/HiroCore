<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\entity\object\PrimedTNT;
use pocketmine\world\Position;
use pocketmine\world\sound\FizzSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class TntSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Tnt", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$location = clone $player->getLocation();
		$location->x -= 3;
		$location->y += 4;

		for ($i = 0; $i < 4; $i++) {
			(new PrimedTNT($location))->spawnToAll();
			$location->x += 2;
			$location->y += 2;
		}

		$player->sendSound(new FizzSound());
	}
}