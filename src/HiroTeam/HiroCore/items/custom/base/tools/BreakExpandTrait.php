<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\world\HiroWorld;
use pocketmine\block\Block;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\item\Item;
use pocketmine\world\Position;

trait BreakExpandTrait
{
    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 1, # behind
        'y1' => 1, # on top
        'y2' => 1, # on bottom
        'z1' => 1, # right
        'z2' => 1 # left
    ];

    public function breakBlock(BlockBreakEvent $event): void
    {
        /** @var HiPlayer $player */
        $player = $event->getPlayer();
        $drops = $this->expandBreak($player, $event->getBlock(), $this);
        $event->setDrops([...$event->getDrops(), ...$drops]);
    }

    /**
     * @param HiPlayer $player
     * @param Block $block
     * @param Item $item
     * @return Item[]
     */
    public function expandBreak(HiPlayer $player, Block $block, Item $item): array
    {
        if (!$this->canBreak($block)) return [];
        $blockPosition = $block->getPosition();
        $yaw = $player->getLocation()->getYaw();
        $world = $blockPosition->getWorld();
        $maxY = $blockPosition->getY() + $this->expension['y1'];
        $minY = $blockPosition->getY() - $this->expension['y2'];

        if ($yaw >= 45 && 135 >= $yaw) { #-x
            $minX = $blockPosition->getX() - $this->expension['x1'];
            $maxX = $blockPosition->getX() + $this->expension['x2'];
            $minZ = $blockPosition->getZ() - $this->expension['z1'];
            $maxZ = $blockPosition->getZ() + $this->expension['z2'];

        } elseif ($yaw >= 135 && 225 >= $yaw) { #-z
            $minX = $blockPosition->getX() - $this->expension['z2'];
            $maxX = $blockPosition->getX() + $this->expension['z1'];

            $minZ = $blockPosition->getZ() - $this->expension['x1'];
            $maxZ = $blockPosition->getZ() + $this->expension['x2'];
        } elseif ($yaw >= 225 && 315 >= $yaw) { #+x
            $minX = $blockPosition->getX() - $this->expension['x2'];
            $maxX = $blockPosition->getX() + $this->expension['x1'];
            $minZ = $blockPosition->getZ() - $this->expension['z2'];
            $maxZ = $blockPosition->getZ() + $this->expension['z1'];
        } else { #+z
            $minX = $blockPosition->getX() - $this->expension['z1'];
            $maxX = $blockPosition->getX() + $this->expension['z2'];
            $minZ = $blockPosition->getZ() - $this->expension['x2'];
            $maxZ = $blockPosition->getZ() + $this->expension['x1'];
        }
        $drops = [];
        for ($x = $minX; $x <= $maxX; $x++) {
            for ($y = $minY; $y <= $maxY; $y++) {
                for ($z = $minZ; $z <= $maxZ; $z++) {
                    if (
                        $blockPosition->getX() === $x &&
                        $blockPosition->getY() === $y &&
                        $blockPosition->getZ() === $z
                    ) continue;
                    $targetPosition = new Position($x, $y, $z, $world);
                    if (!HiroWorld::getInstance()->canInteract($player, $targetPosition)) continue;
                    $targetBlock = $world->getBlock($targetPosition);
                    if (!$this->canBreak($targetBlock)) continue;
                    $drop = $targetBlock->getDrops($item);
                    $drops = [...$drops, ...$drop];
                    $targetBlock->onBreak($item, $player);
                    $item->onDestroyBlock($targetBlock);
                    $xpDrop = $targetBlock->getXpDropForTool($item);
                    if ($xpDrop > 0) {
                        $world->dropExperience($targetPosition->add(0.5, 0.5, 0.5), $xpDrop);
                    }
                }
            }
        }
        $playerInventory = $player->getInventory();
        $playerInventory->setItemInHand($item);
        return $drops;
    }

    abstract protected function canBreak(Block $block): bool;
}