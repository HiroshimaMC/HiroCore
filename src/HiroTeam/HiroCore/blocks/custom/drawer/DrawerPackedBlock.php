<?php

namespace HiroTeam\HiroCore\blocks\custom\drawer;

use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\RotatableTrait;
use HiroTeam\HiroCore\blocks\custom\base\BaseDrawer;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\BlockTransaction;

class DrawerPackedBlock  extends Block implements Permutable
{
    use RotatableTrait;
    function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null): bool
    {
        $id = $item->getId();
        if (array_key_exists($id, BaseDrawer::DRAWER_PACKED)){
            /** @var BaseDrawer $drawer */
            $drawer = BlockFactory::getInstance()->get(BaseDrawer::DRAWER_PACKED[$id], 0);
            $drawer->fromPacked($item);
            $drawer->place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
        }
        return true;
    }
}