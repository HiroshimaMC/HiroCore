<?php

namespace HiroTeam\HiroCore\blocks\vanilla\wood;

use pocketmine\block\utils\PillarRotationInMetadataTrait;

class Log extends Wood {

	use PillarRotationInMetadataTrait;

	protected function getAxisMetaShift() : int{
		return 0;
	}

}