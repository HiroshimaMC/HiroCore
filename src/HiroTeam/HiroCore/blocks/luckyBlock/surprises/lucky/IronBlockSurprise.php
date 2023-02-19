<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Location;
use pocketmine\entity\object\FallingBlock;
use pocketmine\world\Position;
use pocketmine\world\sound\AnvilUseSound;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\player\HiPlayer;

class IronBlockSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Iron Block", LuckyLevel::LUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		(new FallingBlock(Location::fromObject($position->round()->add(0.5, 8, 0.5), $position->getWorld()), VanillaBlocks::IRON()))->spawnToAll();
		$player->sendSound(new AnvilUseSound());
	}
}