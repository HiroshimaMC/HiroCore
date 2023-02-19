<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral;

use pocketmine\item\VanillaItems;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class CookieSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Cookies", LuckyLevel::NEUTRAL);
	}

	public function activate(HiPlayer $player, Position $position): void {
		for ($i = 0; $i < 15; $i++) {
			$player->getWorld()->dropItem(
				$player->getPosition()->add(mt_rand(-4, 4), 10, mt_rand(-4, 4)),
				VanillaItems::COOKIE()
			);
		}
	}
}