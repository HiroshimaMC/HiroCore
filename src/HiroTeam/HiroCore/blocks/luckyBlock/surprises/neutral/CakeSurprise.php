<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral;

use pocketmine\block\VanillaBlocks;
use pocketmine\world\Position;
use pocketmine\world\sound\BlockPlaceSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class CakeSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Cake", LuckyLevel::NEUTRAL);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$position->getWorld()->setBlock($position, VanillaBlocks::CAKE()->setBites(mt_rand(0, 4)));
		$player->sendSound(new BlockPlaceSound(VanillaBlocks::CAKE()));
	}
}