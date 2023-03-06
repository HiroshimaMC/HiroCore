<?php

namespace HiroTeam\HiroCore\blocks\custom\base;

use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\RotatableTrait;
use pocketmine\block\Block;

abstract class BaseDrawer extends Block implements Permutable
{
    use RotatableTrait;
}