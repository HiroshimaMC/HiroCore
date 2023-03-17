<?php

namespace HiroTeam\HiroCore\items\custom\base\utility;

use HiroTeam\HiroCore\blocks\custom\Jammer;
use HiroTeam\HiroCore\items\custom\base\tiers\ICustomTier;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\player\instances\scoreboard\Scoreboard;
use HiroTeam\HiroCore\player\instances\scoreboard\ScoreboardContent;
use HiroTeam\HiroCore\tile\custom\JammerTile;
use HiroTeam\HiroCore\world\HiroWorld;
use pocketmine\block\tile\Chest as TileChest;
use pocketmine\block\tile\NormalFurnace;
use pocketmine\block\tile\Tile;
use pocketmine\block\TrappedChest;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\TieredTool;
use pocketmine\item\Tool;

abstract class BaseUnclaimFinder extends TieredTool
{

    const TILES_CLASSES = [
        TileChest::class,
        NormalFurnace::class
    ];

    const ICON = [
        856 => '',
        827 => '',
        815 => '',
        842 => ''
    ];

    protected int $chunkRadius = 3;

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

        $jammers = [];
        $detectedTiles = [];
        for ($chunkX = $minX; $chunkX <= $maxX; $chunkX++) {
            for ($chunkZ = $minZ; $chunkZ <= $maxZ; $chunkZ++) {
                $chunk = $world->getChunk($chunkX, $chunkZ);
                if (!$chunk) {
                   $chunk = $world->loadChunk($chunkX, $chunkZ);
                }
                if (!$chunk) continue;

                foreach ($chunk->getTiles() as $tile){
                    if ($tile instanceof JammerTile){
                        $jammers[] = $tile;
                        continue;
                    }
                    foreach (self::TILES_CLASSES as $class){
                        if ($tile instanceof $class){
                            $detectedTiles[] = $tile;
                            break;
                        }
                    }
                }
            }
        }
        /** @var \HiroTeam\HiroCore\tile\custom\JammerTile $jammer */
        foreach ($jammers as $jammer){
            $i = 0;
            /** @var Tile $tile */
            foreach ($detectedTiles as $index => $tile){
                if(
                    $i < Jammer::RANGE &&
                    HiroWorld::getInstance()->isSquareAround($jammer->getPosition(), $tile->getPosition(), Jammer::RADIUS)
                ){
                    unset($detectedTiles[$index]);
                    $i++;
                }
            }
        }
        $count = count($detectedTiles);
        $player->getScoreboard()->setContent(Scoreboard::UNCLAIM_FINDER, new ScoreboardContent(0,1, "$count %%%%" . self::ICON[$this->getId()]));
        $player->getScoreboard()->sendToPlayer();
    }
}