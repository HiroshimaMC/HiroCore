<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\entity\Location;
use pocketmine\Server;
use pocketmine\utils\Config;

class WarpAPI
{
    private static WarpAPI $instance;
    private Config $data;

    public function __construct()
    {
        self::$instance = $this;
        $this->data = new Config(Loader::getInstance()->getDataFolder() . 'warp.yml', Config::YAML);
    }

    public function getWarpPositionByName(string $warp): ?Location{
        $warp = $this->data->get($warp);
        /** @var HiPlayer $warp */
        if (!$warp) return null;
        [$x, $y, $z, $yaw, $pitch,$worldName] = explode(':', $warp);
        $world = Server::getInstance()->getWorldManager()->getWorldByName($worldName);
        if (!$world) return null;
        return new Location($x, $y, $z, $world, $yaw, $pitch);
    }


    public function setWarp(string $warp, Location $location){
        $x = $location->getX();
        $y = $location->gety();
        $z = $location->getZ();
        $yaw = $location->getYaw();
        $pitch = $location->getPitch();
        $worldName = $location->getWorld()->getFolderName();
        $this->data->set($warp, "$x:$y:$z:$yaw:$pitch:$worldName");
        $this->data->save();
    }

    /**
     * @return string[]
     */
    public function getAllWarpsName(): array{
        return array_keys($this->data->getAll());
    }

    public function delWarpByName(string $warp): bool{
        $targetWarp = $this->data->get($warp);
        if (!$targetWarp) return false;
        $this->data->remove($warp);
        $this->data->save();
        return true;
    }

    /**
     * @return WarpAPI
     */
    public static function getInstance(): WarpAPI
    {
        return self::$instance;
    }


}