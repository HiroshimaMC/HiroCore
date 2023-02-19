<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Location;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\entities\Lightning;
use HiroTeam\HiroCore\player\HiPlayer;

class DiamondBlockSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Diamond Block with Lightning", LuckyLevel::LUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$position->getWorld()->setBlock($position, VanillaBlocks::DIAMOND());
		$pos = clone $position;
		$pos->y++;
		(new Lightning(Location::fromObject($pos, $pos->getWorld())))->spawnToAll();}
}