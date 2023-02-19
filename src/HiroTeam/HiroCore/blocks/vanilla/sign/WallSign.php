<?php

namespace HiroTeam\HiroCore\blocks\vanilla\sign;

use pocketmine\block\BaseSign;
use pocketmine\block\Block;
use pocketmine\block\utils\NormalHorizontalFacingInMetadataTrait;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\math\Axis;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\utils\AssumptionFailedError;
use pocketmine\world\BlockTransaction;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;
use HiroTeam\HiroCore\items\VanillaItemsIds;

class WallSign extends BaseSign{ //TODO: WallSign is final in PM:(
	use NormalHorizontalFacingInMetadataTrait;

	protected function getSupportingFace() : int{
		return Facing::opposite($this->facing);
	}

	public function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null) : bool{
		if(Facing::axis($face) === Axis::Y){
			return false;
		}
		$this->facing = $face;
		return parent::place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
	}

	public function getDrops(Item $item): array {
		return match($this->getId()){
			VanillaBlockIds::CRIMSON_WALL_SIGN => [ItemFactory::getInstance()->get(VanillaItemsIds::CRIMSON_SIGN)],
			VanillaBlockIds::WARPED_WALL_SIGN => [ItemFactory::getInstance()->get(VanillaItemsIds::WARPED_SIGN)],
			default => throw new AssumptionFailedError("Unreachable")
		};
	}
}