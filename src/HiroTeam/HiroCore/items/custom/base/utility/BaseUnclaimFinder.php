<?php

namespace HiroTeam\HiroCore\items\custom\base\utility;

use HiroTeam\HiroCore\items\custom\base\tiers\ICustomTier;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\player\instances\scoreboard\Scoreboard;
use HiroTeam\HiroCore\player\instances\scoreboard\ScoreboardContent;
use pocketmine\block\tile\Chest;
use pocketmine\block\tile\NormalFurnace;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\TieredTool;
use pocketmine\item\Tool;

abstract class BaseUnclaimFinder extends TieredTool
{

    protected int $chunkRadius = 3;

    const TILES_CLASSES = [
        Chest::class,
        NormalFurnace::class
    ];

    public function __construct(ItemIdentifier $identifier, string $name, ICustomTier $tier)
    {
        Tool::__construct($identifier, $name);
        $this->tier = $tier;
    }

    public function getFuelTime(): int
    {
        return 0;
    }

    public function onUse(HiPlayer $player)
    {
        $playerInventory = $player->getInventory();
        if ($playerInventory->getItemInHand()->getId() !== $this->getId()) return;
        $this->applyDamage(1);
        $playerInventory->setItemInHand($this);
        $position = $player->getPosition();

        $world = $position->getWorld();
        $centerChunkX = floor($position->getX() / 16);
        $centerChunkZ = floor($position->getZ() / 16);

        $minX = $centerChunkX - $this->chunkRadius;
        $maxX = $centerChunkX + $this->chunkRadius;

        $minZ = $centerChunkZ - $this->chunkRadius;
        $maxZ = $centerChunkZ + $this->chunkRadius;

        $count = 0;
        for ($chunkX = $minX; $chunkX <= $maxX; $chunkX++) {
            for ($chunkZ = $minZ; $chunkZ <= $maxZ; $chunkZ++) {
                $chunk = $world->getChunk($chunkX, $chunkZ);
                if (!$chunk) {
                   $chunk = $world->loadChunk($chunkX, $chunkZ);
                }
                if (!$chunk) continue;
                foreach ($chunk->getTiles() as $tile){
                    foreach (self::TILES_CLASSES as $class){
                        if ($tile instanceof $class){
                            $count++;
                            break;
                        }
                    }
                }
            }
        }
        $player->getScoreboard()->setContent(Scoreboard::UNCLAIM_FINDER, new ScoreboardContent(0,1, "$count %%%% [UI]"));
        $player->getScoreboard()->sendToPlayer();
    }
}