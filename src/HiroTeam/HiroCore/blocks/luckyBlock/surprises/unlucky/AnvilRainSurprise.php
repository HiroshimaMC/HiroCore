<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\block\VanillaBlocks;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class AnvilRainSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Anvil Rain", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$world = $player->getWorld();
		$location = clone $player->getLocation();
		for ($x = $location->getX() - 1; $x <= $location->getX() + 1; $x++) {
			for ($z = $location->getZ() - 1; $z <= $location->getZ() + 1; $z++) {
				for ($y = $location->getY() - 1; $y <= $location->getY() + 2; $y++) {

					if ($x === $location->getX() && $z === $location->getZ()) {
						$placeBlock = match ($y) {
							$location->getY(), $location->getY() + 1, $location->getY() + 2 => VanillaBlocks::AIR(),
							$location->getY() - 1 => VanillaBlocks::STONE_BRICKS(),
							default => false
						};

						if (!$placeBlock) continue;

						$world->setBlockAt($x, $y, $z, $placeBlock);
						continue;
					}

					if ($y === $location->getY() - 1) $world->setBlockAt($x, $y, $z, VanillaBlocks::STONE_BRICKS());

					if ($y === $location->getY() + 1 || $y === $location->getY() || $y === $location->getY() + 2 || $y === $location->getY() + 3) {
						$world->setBlockAt($x, $y, $z, VanillaBlocks::IRON_BARS());
					}
				}
			}
		}

		for ($i = 20; $i < 23; $i++) $world->setBlockAt($location->x, $location->y + $i, $location->z, VanillaBlocks::ANVIL());
	}
}