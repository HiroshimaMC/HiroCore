<?php

namespace HiroTeam\HiroCore\blocks\vanilla\campfire;

use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use HiroTeam\HiroCore\items\VanillaItemsIds;

class SoulCampfire extends Campfire {

    public function isSoul(): bool {
        return true;
    }

    public function getDropsForCompatibleTool(Item $item): array{
        return [
            ItemFactory::getInstance()->get(VanillaItemsIds::SOUL_SOIL_ITEM, 0)
        ];
    }
}