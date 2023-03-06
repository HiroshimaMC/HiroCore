<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\world\HiroWorld;
use pocketmine\block\Block;
use pocketmine\item\Durable;
use pocketmine\player\Player;
use pocketmine\world\Position;

trait PlaceExpandTrait
{
    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 1, # behind
        'y1' => 1, # on top
        'y2' => 1, # on bottom
        'z1' => 1, # right
        'z2' => 1 # left
    ];

    public function expandPlace(HiPlayer $player, Durable $item, Position $position, bool $canReplaceBlock = false): bool
    {
        $yaw = $player->getLocation()->getYaw();
        $world = $position->getWorld();
        $maxY = $position->getY() + $this->expension['y1'];
        $minY = $position->getY() - $this->expension['y2'];

        if ($yaw >= 45 && 135 >= $yaw) { #-x
            $minX = $position->getX() - $this->expension['x1'];
            $maxX = $position->getX() + $this->expension['x2'];
            $minZ = $position->getZ() - $this->expension['z1'];
            $maxZ = $position->getZ() + $this->expension['z2'];

        } elseif ($yaw >= 135 && 225 >= $yaw) { #-z
            $minX = $position->getX() - $this->expension['z2'];
            $maxX = $position->getX() + $this->expension['z1'];

            $minZ = $position->getZ() - $this->expension['x1'];
            $maxZ = $position->getZ() + $this->expension['x2'];
        } elseif ($yaw >= 225 && 315 >= $yaw) { #+x
            $minX = $position->getX() - $this->expension['x2'];
            $maxX = $position->getX() + $this->expension['x1'];
            $minZ = $position->getZ() - $this->expension['z2'];
            $maxZ = $position->getZ() + $this->expension['z1'];
        } else { #+z
            $minX = $position->getX() - $this->expension['z1'];
            $maxX = $position->getX() + $this->expension['z2'];
            $minZ = $position->getZ() - $this->expension['x2'];
            $maxZ = $position->getZ() + $this->expension['x1'];
        }
        $startDamage = $item->getDamage();
        for ($x = $minX; $x <= $maxX; $x++) {
            for ($y = $minY; $y <= $maxY; $y++) {
                for ($z = $minZ; $z <= $maxZ; $z++) {
                    if (
                        $position->getX() === $x &&
                        $position->getY() === $z &&
                        $position->getZ() === $z
                    ) continue;
                    $targetPosition = new Position($x, $y, $z, $world);
                    if (!HiroWorld::getInstance()->canInteract($player, $targetPosition)) continue;
                    $targetBlock = $world->getBlock($targetPosition);
                    if (!$canReplaceBlock && $targetBlock->getId() !== 0) continue;
                    $blockToPlace = $this->getBlockToPlace($player, $targetPosition);
                    if (!$blockToPlace) continue;

                    $world->setBlock($targetPosition, $blockToPlace);
                    $item->applyDamage(1);
                }
            }
        }
        if ($item->getDamage() === $startDamage) return false;
        $playerInventory = $player->getInventory();
        $playerInventory->setItemInHand($item);
        return true;
    }

    abstract protected function getBlockToPlace(Player$player, Position $position): ?Block;
}