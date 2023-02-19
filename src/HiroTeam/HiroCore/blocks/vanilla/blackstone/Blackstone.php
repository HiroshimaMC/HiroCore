<?php

namespace HiroTeam\HiroCore\blocks\vanilla\blackstone;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\Opaque;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\BlockTransaction;

class Blackstone extends Opaque {

	public function __construct(BlockIdentifier $idInfo, string $name, BlockBreakInfo $breakInfo) {
		parent::__construct($idInfo, $name, $breakInfo);
	}

	public function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null): bool {
		$this->getPosition()->getWorld()->setBlock($this->getPosition(), $blockReplace);
		return parent::place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
	}
}