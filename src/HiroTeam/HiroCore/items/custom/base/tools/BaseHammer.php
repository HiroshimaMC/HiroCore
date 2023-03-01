<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use pocketmine\block\Block;
use pocketmine\block\BlockToolType;

abstract class BaseHammer extends BasePickaxe
{
    use BreakExpandTrait;

    protected function canBreak(Block $block): bool
    {
        return $block->getBreakInfo()->getToolType() === BlockToolType::PICKAXE;
    }

}