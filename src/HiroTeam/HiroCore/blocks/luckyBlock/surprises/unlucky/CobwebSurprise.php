<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\math\Vector3;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class CobwebSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Cobweb", LuckyLevel::UNLUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$pos = clone $player->getPosition();

		for ($x = $pos->x - 2; $x <= $pos->x + 2; $x++) {
			for ($z = $pos->z - 2; $z <= $pos->z + 2; $z++) {
				$player->getWorld()->setBlock(new Vector3($x, $pos->y, $z), VanillaBlocks::COBWEB());
			}
		}

		$player->getEffects()->add(new EffectInstance(VanillaEffects::BLINDNESS(), 5 * 20, 10, false));
	}
}