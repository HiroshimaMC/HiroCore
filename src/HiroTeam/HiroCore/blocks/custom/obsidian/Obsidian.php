<?php

namespace HiroTeam\HiroCore\blocks\custom\obsidian;

use HiroTeam\HiroCore\blocks\custom\base\BaseDurabilityObsidian;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockToolType;
use pocketmine\block\NetherPortal;
use pocketmine\item\ToolTier;

class Obsidian extends BaseDurabilityObsidian {

    protected float $resistance = 50;

    public function __construct(){
        parent::__construct(
            new BlockIdentifier(VanillaBlockIds::OBSIDIAN, 0),
            "Obsidian",
            new BlockBreakInfo(
                35.0,
                BlockToolType::PICKAXE,
                ToolTier::DIAMOND()->getHarvestLevel(),
                BaseDurabilityObsidian::DEFAULT_BLAST_RESISTANCE)
        );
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