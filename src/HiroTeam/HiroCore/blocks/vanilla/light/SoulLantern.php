<?php

namespace HiroTeam\HiroCore\blocks\vanilla\light;

use pocketmine\block\Lantern;

class SoulLantern extends Lantern {
	public function getLightLevel(): int  {
		return 10;
	}
}