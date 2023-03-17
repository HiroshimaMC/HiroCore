<?php

namespace HiroTeam\HiroCore\tile\custom;

use pocketmine\block\BlockFactory;
use pocketmine\block\Furnace as BlockFurnace;
use pocketmine\block\inventory\FurnaceInventory;
use pocketmine\block\tile\NormalFurnace;
use pocketmine\crafting\FurnaceType;
use pocketmine\inventory\CallbackInventoryListener;
use pocketmine\inventory\Inventory;
use pocketmine\math\Vector3;
use pocketmine\world\World;

class RadiumFurnaceTile extends NormalFurnace
{
    public function __construct(World $world, Vector3 $pos){
        parent::__construct($world, $pos);
        $this->inventory = new FurnaceInventory($this->position, $this->getFurnaceType());
        $this->inventory->getListeners()->add(CallbackInventoryListener::onAnyChange(
            static function(Inventory $unused) use ($world, $pos) : void{
                $world->scheduleDelayedBlockUpdate($pos, 1);
            })
        );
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