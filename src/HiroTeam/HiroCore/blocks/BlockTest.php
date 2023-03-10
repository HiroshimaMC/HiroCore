<?php

namespace HiroTeam\HiroCore\blocks;

use customiesdevs\customies\block\permutations\BlockProperty;
use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\RotatableTrait;
use pocketmine\block\Block;

class BlockTest extends Block implements Permutable
{
    use RotatableTrait;
    /**
     * @return BlockProperty[]
     */
    public function getBlockProperties(): array {
        return [
            new BlockProperty("customies:rotation", [
                'firstState',
                'secondState'
            ]),
        ];
    }

    public function getPermutations(): array
    {
        // TODO: Implement getPermutations() method.
    }

    public function getCurrentBlockProperties(): array
    {
        // TODO: Implement getCurrentBlockProperties() method.
    }
}