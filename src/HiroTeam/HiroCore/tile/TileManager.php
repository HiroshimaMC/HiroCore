<?php

namespace HiroTeam\HiroCore\tile;

use pocketmine\block\tile\TileFactory;
use HiroTeam\HiroCore\tile\vanilla\Campfire;
use HiroTeam\HiroCore\tile\vanilla\Conduit;

class TileManager {
	public static function init() : void{
		$tf = TileFactory::getInstance();
		$tf->register(Campfire::class, ["Campfire", "minecraft:campfire"]);
		$tf->register(Conduit::class, ["Conduit", "minecraft:conduit"]);
	}
}