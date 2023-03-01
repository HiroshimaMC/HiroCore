<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use pocketmine\block\Block;

abstract class BaseAdvancedAxe extends BaseAxe
{
    use BreakExpandTrait;

    private const  WOOD_BLOCK_ID = [
        17,
        162,
        467
    ];

    protected function canBreak(Block $block): bool
    {
        return in_array($block->getId(), self::WOOD_BLOCK_ID);
    }

}