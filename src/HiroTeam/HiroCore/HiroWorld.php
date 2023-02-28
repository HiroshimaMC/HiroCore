<?php

namespace HiroTeam\HiroCore;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\player\HiPlayer;
use MihaiChirculete\WorldGuard\WorldGuard;
use pocketmine\permission\DefaultPermissions;
use pocketmine\player\Player;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\Position;

class HiroWorld
{
    use SingletonTrait;

    public function canBreak(Player $player, Position $position): bool{
        if ($player->hasPermission('admin')) return true;
        /** @var HiPlayer $player */
        if (($region = WorldGuard::getInstance()->getRegionFromPosition($position)) !== ""){
            if ($region->getFlag("pluginbypass") === "false"){
                if ($region->getFlag("block-break") === "false"){
                    if($player->hasPermission("worldguard.break." . $region->getName()) || $player->hasPermission("worldguard.block-break." . $region->getName())){
                        return true;
                    }
                    else if($player->hasPermission("worldguard.break-bypass")){
                        return true;
                    }
                    else if ($player->hasPermission(DefaultPermissions::ROOT_OPERATOR)){
                        return true;
                    }
                    else{
                        return false;
                    }
                }
            }
        }

        $chunkX = floor($position->getX() / 16);
        $chunkZ = floor($position->getZ() / 16);
        $targetClaim = FactionAPI::getClaim($position->getWorld()->getFolderName(), $chunkX, $chunkZ);
        if ($targetClaim && $targetClaim['factionName'] !== $player->getFactionName()){
           return false;
        }
        return true;
    }
}