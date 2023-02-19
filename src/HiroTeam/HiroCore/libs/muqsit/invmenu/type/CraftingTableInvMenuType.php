<?php

namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type;

use pocketmine\block\inventory\CraftingTableInventory;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\types\inventory\WindowTypes;
use pocketmine\player\Player;
use pocketmine\world\Position;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\graphic\InvMenuGraphic;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\util\InvMenuTypeBuilders;

class CraftingTableInvMenuType implements InvMenuType {

	/** @var InvMenuType */
	private InvMenuType $inner;

	public function __construct() {
		$this->inner = InvMenuTypeBuilders::BLOCK_FIXED()
			->setBlock(VanillaBlocks::CRAFTING_TABLE())
			->setSize(9)
			->setNetworkWindowType(WindowTypes::WORKBENCH)
			->build();
	}

	public function createGraphic(InvMenu $menu, Player $player): ?InvMenuGraphic {
		return $this->inner->createGraphic($menu, $player);
	}

	public function createInventory(): Inventory {
		return new CraftingTableInventory(Position::fromObject(Vector3::zero(), null));
	}
}