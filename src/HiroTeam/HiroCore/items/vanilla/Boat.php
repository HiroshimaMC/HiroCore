<?php

namespace HiroTeam\HiroCore\items\vanilla;

use pocketmine\block\Block;
use pocketmine\block\utils\TreeType;
use pocketmine\entity\Location;
use pocketmine\item\Boat as PMBoat;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use HiroTeam\HiroCore\entities\normal\Boat as BoatEntity;

class Boat extends PMBoat {

	public function __construct(TreeType $treeType) {
		parent::__construct(new ItemIdentifier(ItemIds::BOAT, $treeType->getMagicNumber()), "Boat", $treeType);
		$this->name = $this->getVanillaName();
    }

	public function getVanillaName(): string {
		$names = [
			TreeType::OAK()->getMagicNumber() => "%item.boat.oak.name",
			TreeType::SPRUCE()->getMagicNumber() => "%item.boat.spruce.name",
			TreeType::BIRCH()->getMagicNumber() => "%item.boat.birch.name",
			TreeType::JUNGLE()->getMagicNumber() => "%item.boat.jungle.name",
			TreeType::ACACIA()->getMagicNumber() => "%item.boat.acacia.name",
			TreeType::DARK_OAK()->getMagicNumber() => "%item.boat.dark_oak.name",
		];
		return $names[$this->getMeta()];
	}

	public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector): ItemUseResult {
		if ($player->isSurvival(true)) {
			$player->getInventory()->setItemInHand($this->pop());
		}
		(new BoatEntity(Location::fromObject($blockClicked->getPosition(), $player->getWorld())))->spawnToAll();
		return ItemUseResult::SUCCESS();
	}
}