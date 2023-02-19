<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky;

use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Location;
use pocketmine\entity\object\FallingBlock;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\entities\Lightning;
use HiroTeam\HiroCore\player\HiPlayer;

class EmeraldBlockSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Emerald Block", LuckyLevel::LUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		(new Lightning(Location::fromObject($position, $position->getWorld())))->spawnToAll();

		$i = 26;
		foreach (DyeColor::getAll() as $color) {
			(new FallingBlock(
				Location::fromObject($position->round()->add(0.5, $i, 0.5), $position->getWorld()),
				VanillaBlocks::STAINED_CLAY()->setColor($color)
			))->spawnToAll();

			$i += 2;
			if ($i >= 46) break;
		}

		(new FallingBlock(Location::fromObject($position->round()->add(0.5, $i, 0.5), $position->getWorld()), VanillaBlocks::EMERALD()))->spawnToAll();
	}
}