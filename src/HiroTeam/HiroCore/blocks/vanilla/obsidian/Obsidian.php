<?php

namespace HiroTeam\HiroCore\blocks\vanilla\obsidian;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockToolType;
use pocketmine\block\NetherPortal;
use pocketmine\block\Opaque;
use pocketmine\item\ToolTier;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;

class Obsidian extends Opaque {

    public function __construct(){
        parent::__construct(new BlockIdentifier(VanillaBlockIds::OBSIDIAN, 0), "Obsidian", new BlockBreakInfo(35.0, BlockToolType::PICKAXE, ToolTier::DIAMOND()->getHarvestLevel(), 6000.0));
    }

    public function getAffectedBlocks() : array {
        $return = [$this];
        foreach($this->getAllSides() as $block) {
            if($block instanceof NetherPortal)
                $return[] = $block;
        }
        return $return;
    }

}