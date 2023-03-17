<?php

namespace HiroTeam\HiroCore\tile;

use HiroTeam\HiroCore\tile\custom\DrawerTile;
use HiroTeam\HiroCore\tile\custom\JammerTile;
use HiroTeam\HiroCore\tile\custom\RadiumFurnaceTile;
use HiroTeam\HiroCore\tile\custom\XpBushTile;
use HiroTeam\HiroCore\tile\custom\XpStorageTile;
use HiroTeam\HiroCore\tile\vanilla\Campfire;
use HiroTeam\HiroCore\tile\vanilla\Conduit;
use pocketmine\block\tile\TileFactory;

class TileManager {
	public static function init() : void{
		$tf = TileFactory::getInstance();
		$tf->register(Campfire::class, ["Campfire", "minecraft:campfire"]);
		$tf->register(Conduit::class, ["Conduit", "minecraft:conduit"]);
        $tf->register(DrawerTile::class, ['Drawer']);
        $tf->register(RadiumFurnaceTile::class, ['Radium furnace']);
        $tf->register(JammerTile::class, ['Jammer']);
        $tf->register(XpStorageTile::class, ['Xp storage']);
        $tf->register(XpBushTile::class, ['Xp storage']);
	}
}