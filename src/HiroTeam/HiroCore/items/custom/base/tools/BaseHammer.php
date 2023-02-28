<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\HiroWorld;
use pocketmine\block\VanillaBlocks;
use pocketmine\event\block\BlockBreakEvent;

abstract class BaseHammer extends BasePickaxe
{
    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 1, # behind
        'y1' => 1, # on top
        'y2' => 1, # on bottom
        'z1' => 1, # right
        'z2' => 1 # left
    ];

    public function breakBlock (BlockBreakEvent $event){
        $player = $event->getPlayer();
        $yaw = $player->getLocation()->getYaw();
        $blockPosition = $event->getBlock()->getPosition();
        $world = $blockPosition->getWorld();

        $maxY = $blockPosition->getY() + $this->expension['y1'];
        $minY = $blockPosition->getY() - $this->expension['y2'];

        if ($yaw >= 45 && 135 >= $yaw){ #-x
            $minX = $blockPosition->getX() - $this->expension['x1'];
            $maxX = $blockPosition->getX() + $this->expension['x2'];
            $minZ = $blockPosition->getZ() - $this->expension['z1'];
            $maxZ = $blockPosition->getZ() + $this->expension['z2'];

        } elseif ($yaw >= 135 && 225 >= $yaw) { #-z
            $minX = $blockPosition->getX() - $this->expension['z2'];
            $maxX = $blockPosition->getX() + $this->expension['z1'];

            $minZ = $blockPosition->getZ() - $this->expension['x1'];
            $maxZ = $blockPosition->getZ() + $this->expension['x2'];
        } elseif ($yaw >= 225 && 315 >= $yaw){ #+x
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
        for ($x = $minX; $x <= $maxX; $x++){
            for ($y = $minY; $y <= $maxY; $y++){
                for ($z = $minZ; $z <= $maxZ; $z++){
                    if (
                        $blockPosition->getX() === $x &&
                        $blockPosition->getY() === $z &&
                        $blockPosition->getZ() === $z
                    ) continue;
                    if (!HiroWorld::getInstance()->canBreak($player, $blockPosition)) return;
                    $targetBlock = $world->getBlockAt($x, $y, $z);
                    $drop = $targetBlock->getDrops($this);
                    $event->setDrops([...$event->getDrops(), ...$drop]);
                    $this->onDestroyBlock($targetBlock);
                    $world->setBlockAt($x, $y, $z, VanillaBlocks::AIR());
                }
            }
        }
    }
}