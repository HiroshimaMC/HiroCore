<?php

namespace HiroTeam\HiroCore\tile\custom;

use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeIds;
use pocketmine\block\BlockFactory;
use pocketmine\block\Furnace as BlockFurnace;
use pocketmine\block\inventory\FurnaceInventory;
use pocketmine\block\tile\Furnace;
use pocketmine\block\tile\Spawnable;
use pocketmine\crafting\FurnaceType;
use pocketmine\math\Vector3;
use pocketmine\world\World;

class RadiumFurnaceTile extends Furnace
{
    public function __construct(World $world, Vector3 $pos)
    {
        Spawnable::__construct($world, $pos);
    }


    protected function onStartSmelting() : void{
        $block = $this->getBlock();
        if($block instanceof BlockFurnace && !$block->isLit()){
            $block->setLit(true);
            $this->position->getWorld()->setBlock($block->getPosition(), BlockFactory::getInstance()->get(1021, $block->getMeta()));
        }
    }

    protected function onStopSmelting() : void{
        $block = $this->getBlock();
        if($block instanceof BlockFurnace && $block->isLit()){
            $block->setLit(false);
            $this->position->getWorld()->setBlock($block->getPosition(), BlockFactory::getInstance()->get(1020, $block->getMeta()));
        }
    }

    public function getFurnaceType() : FurnaceType{
        return FurnaceType::RADIUM_FURNACE();
    }

}