<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\block\VanillaBlocks;
use pocketmine\math\Vector3;
use pocketmine\world\Position;
use pocketmine\world\sound\BucketFillWaterSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class EnclosedWaterSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Enclosed Water Pool", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$world = $player->getWorld();
		$location = clone $player->getLocation();
		for ($x = $location->getX() - 1; $x <= $location->getX() + 1; $x++) {
			for ($z = $location->getZ() - 1; $z <= $location->getZ() + 1; $z++) {
				for ($y = $location->getY() - 1; $y <= $location->getY() + 2; $y++) {

					if ($x === $location->getX() && $z === $location->getZ() && ($y === $location->getY() || $y === $location->getY() + 1)) {
						$world->setBlockAt($x, $y, $z, VanillaBlocks::WATER());
						continue;
					}

					if ($y === $location->getY() - 1 || $y === $location->getY() || $y === $location->getY() + 2) {
						$world->setBlockAt($x, $y, $z, VanillaBlocks::OBSIDIAN());
					}

					if ($y === $location->getY() + 1) {
						$world->setBlockAt($x, $y, $z, VanillaBlocks::GLASS_PANE());
					}
				}
			}
		}

		$player->sendSound(new BucketFillWaterSound());
	}
}