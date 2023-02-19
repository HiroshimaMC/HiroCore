<?php

namespace HiroTeam\HiroCore\blocks\vanilla\obsidian;

use pocketmine\block\Opaque;

class CryingObsidian extends Opaque {
    public function getLightLevel(): int {
        return 10;
    }
}