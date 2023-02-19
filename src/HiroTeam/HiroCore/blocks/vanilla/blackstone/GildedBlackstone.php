<?php

namespace HiroTeam\HiroCore\blocks\vanilla\blackstone;

use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\VanillaItems;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;
use HiroTeam\HiroCore\items\VanillaItemsIds;

class GildedBlackstone extends Blackstone {
	public function isAffectedBySilkTouch(): bool  {
		return true;
	}

	public function getDropsForCompatibleTool(Item $item): array  {
		return mt_rand(1, 100) <= 10 ? [
			VanillaItems::GOLD_NUGGET()->setCount(mt_rand(2, 5))
		] : [
			ItemFactory::getInstance()->get(VanillaItemsIds::GILDED_BLACKSTONE, 0)
		];
	}
}