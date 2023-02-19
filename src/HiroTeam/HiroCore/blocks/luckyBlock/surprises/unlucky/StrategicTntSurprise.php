<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\entity\object\PrimedTNT;
use pocketmine\world\Position;
use pocketmine\world\sound\FizzSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\entities\basic\StrategicTNT;
use HiroTeam\HiroCore\player\HiPlayer;

class StrategicTntSurprise extends Surprise {

	public function __construct() {
		parent::__construct("StrategicTnt", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$location = clone $player->getLocation();
		$location->y += 10;
		(new StrategicTNT($location))->spawnToAll();
	}
}