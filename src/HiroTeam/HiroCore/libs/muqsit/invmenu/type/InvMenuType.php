<?php



namespace HiroTeam\HiroCore\libs\muqsit\invmenu\type;

use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\graphic\InvMenuGraphic;
use pocketmine\inventory\Inventory;
use pocketmine\player\Player;

interface InvMenuType {

	public function createGraphic(InvMenu $menu, Player $player): ?InvMenuGraphic;

	public function createInventory(): Inventory;
}