<?php

namespace HiroTeam\HiroCore\world;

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

    public function isArea(Position $position): bool{
        return WorldGuard::getInstance()->getRegionFromPosition($position) !== "";
    }

    public function canInteract(Player $player, Position $position): bool{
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
        return FactionAPI::isPlayerClaimFromPosition($player, $position);
    }
}