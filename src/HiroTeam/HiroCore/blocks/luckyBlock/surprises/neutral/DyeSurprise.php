<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral;

use pocketmine\block\utils\DyeColor;
use pocketmine\data\bedrock\DyeColorIdMap;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIds;
use pocketmine\world\Position;
use pocketmine\world\sound\XpLevelUpSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class DyeSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Dyes", LuckyLevel::NEUTRAL);
	}

	public function activate(HiPlayer $player, Position $position): void {
		foreach (DyeColor::getAll() as $color) {
			for ($i = 0; $i < 2; $i++) {
				$player->getWorld()->dropItem(
					$player->getPosition()->add(mt_rand(-4, 4), 10, mt_rand(-4, 4)),
					ItemFactory::getInstance()->get(ItemIds::DYE, DyeColorIdMap::getInstance()->toId($color))->setCount(3)
				);
			}
		}

		for ($i = 0; $i < 5; $i++) {
			$player->getWorld()->dropExperience($player->getPosition()->add(mt_rand(-4, 4), 10, mt_rand(-4, 4)), 5);
		}

		$player->sendSound(new XpLevelUpSound(100));
	}
}