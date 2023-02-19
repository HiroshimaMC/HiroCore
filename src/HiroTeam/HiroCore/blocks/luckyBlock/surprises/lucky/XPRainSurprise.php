<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky;

use pocketmine\world\Position;
use pocketmine\world\sound\XpLevelUpSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class XPRainSurprise extends Surprise {

	public function __construct() {
		parent::__construct("XP Rain", LuckyLevel::LUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		for ($i = 0; $i < 15; $i++) $player->getWorld()->dropExperience($player->getPosition()->add(mt_rand(-4, 4), 10, mt_rand(-4, 4)), mt_rand(5, 10));
		$player->sendSound(new XpLevelUpSound(100));
	}
}