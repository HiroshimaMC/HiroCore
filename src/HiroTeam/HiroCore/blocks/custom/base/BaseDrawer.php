<?php

namespace HiroTeam\HiroCore\blocks\custom\base;

use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\RotatableTrait;
use HiroTeam\HiroCore\forms\drawer\OpenDrawerForm;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tile\custom\drawer\DrawerTile;
use pocketmine\block\Block;
use pocketmine\block\tile\Spawnable;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\format\Chunk;

abstract class BaseDrawer extends Block implements Permutable
{
    use RotatableTrait;

    const DRAWER_PACKED = [
        -755 => 1009,
        -760 => 1014,
        -762 => 1016,
        -764 => 1018,
    ];

    const PACKING_TAPE_ITEM_ID = 860;

    protected int $maxQuantity = 640;
    protected string $drawerName = '';

    private string $item;

    /**
     * @return int
     */
    public function getMaxQuantity(): int
    {
        return $this->maxQuantity;
    }

    public function writeStateToWorld(): void
    {
        $world = $this->position->getWorld();
        $world->getOrLoadChunkAtPosition($this->position)->setFullBlock($this->position->x & Chunk::COORD_MASK, $this->position->y, $this->position->z & Chunk::COORD_MASK, $this->getFullId());

        $tileType = $this->idInfo->getTileClass();
        $oldTile = $world->getTile($this->position);
        if ($oldTile !== null) {
            if ($tileType === null || !($oldTile instanceof $tileType)) {
                $oldTile->close();
                $oldTile = null;
            } elseif ($oldTile instanceof Spawnable) {
                $oldTile->clearSpawnCompoundCache(); //destroy old network cache
            }
        }
        if ($oldTile === null && $tileType !== null) {
            /** @var DrawerTile $tile */
            $tile = new $tileType($world, $this->position->asVector3());
            if (isset($this->item)) {
                $tile->init($this->item);
            }
            $world->addTile($tile);
        }
    }


    public function fromPacked(Item $item): void
    {
        $tag = $item->getNamedTag();
        if ($tag->getTag('drawerItem')) {
            $this->item = $tag->getString('drawerItem');
        }
    }


    public function getDropsForCompatibleTool(Item $item): array
    {

        $blockPosition = $this->getPosition();
        $world = $blockPosition->getWorld();
        /** @var DrawerTile $tile */
        $tile = $world->getTile($blockPosition);
        $items = [];
        if ($tile) {
            $item = $tile->getItem();
            $quantity = $tile->getQuantity();
            if ($item && $quantity) {
                while ($quantity > 0) {
                    $dropItem = clone $item;
                    $maxCount = $item->getMaxStackSize();
                    if ($maxCount > $quantity) {
                        $maxCount = $quantity;
                    }
                    $dropItem->setCount($maxCount);
                    $items[] = $dropItem;
                    $quantity -= $maxCount;
                }
            }
        }
        return [
            $this->asItem(),
            ...$items
        ];
    }

    /**
     * @return string
     */
    public function getDrawerName(): string
    {
        return $this->drawerName;
    }


}