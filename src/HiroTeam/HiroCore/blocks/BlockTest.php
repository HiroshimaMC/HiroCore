<?php

namespace HiroTeam\HiroCore\blocks;

use customiesdevs\customies\block\permutations\BlockProperty;
use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\RotatableTrait;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\world\Position;

class BlockTest extends Block implements Permutable
{
    use RotatableTrait;
public function __construct(BlockIdentifier $idInfo, string $name, BlockBreakInfo $breakInfo)
{
    $this->idInfo = $idInfo;
    $this->fallbackName = $name;
    $this->breakInfo = $breakInfo;
    $this->position = new Position(0, 0, 0, null);
}

    public function getStateBitmask() : int{
        return $this->idInfo->getVariant();
    }

}