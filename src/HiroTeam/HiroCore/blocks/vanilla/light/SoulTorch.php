<?php

namespace HiroTeam\HiroCore\blocks\vanilla\light;

use pocketmine\block\Torch;

class SoulTorch extends Torch {
	public function getLightLevel() : int{
		return 10;
	}
}