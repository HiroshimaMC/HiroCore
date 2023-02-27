<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\HiroCoreMain;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\server\ChestRefillTask;
use HiroTeam\HiroCore\utils\Format;
use HiroTeam\HiroCore\utils\ItemUtils;
use HiroTeam\HiroCore\utils\RandomByChance;
use pocketmine\block\tile\Chest;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\world\Position;

class ChestRefillApi
{
    private static ChestRefillApi $instance;

    private Config $data;

    private $onDelChestRefill = [];
    private $onCreateChestRefill = [];

    private Config $config;


    public function __construct()
    {
        self::$instance = $this;
        $this->data = new Config(Loader::getInstance()->getDataFolder() . 'data/chestRefill.yml', Config::YAML);
        $this->config = new Config(Loader::getInstance()->getDataFolder() . 'chestRefill.yml', Config::YAML);
        new ChestRefillTask();
    }

    private function add(Position $position){
        $formatPosition = Format::formatPosition($position);
        $this->data->set($formatPosition);
        $this->data->save();
    }

    private function remove(Position $position){
        $formatPosition = Format::formatPosition($position);
        $this->data->remove($formatPosition);
        $this->data->save();
    }

    /**
     * @return ChestRefillApi
     */
    public static function getInstance(): ChestRefillApi
    {
        return self::$instance;
    }

    public function setOnSetChestRefill(HiPlayer $player): void
    {
        $this->onCreateChestRefill[$player->getName()] = true;
    }

    public function setOnDelChestRefill(HiPlayer $player): void
    {
        $this->onDelChestRefill[$player->getName()] = true;
    }

    public function unsetPlayer(HiPlayer $player){
        $playerName = $player->getName();
        unset($this->onDelChestRefill[$playerName]);
        unset($this->onCreateChestRefill[$playerName]);
    }

    public function onInteractChest(HiPlayer $player, Position $position): bool{
        $playerName = $player->getName();
        if (isset($this->onCreateChestRefill[$playerName])){
            $this->add($position);
            $player->sendTranslateMessage('SUCCESS_SET_CHEST_REFILL');
            unset($this->onCreateChestRefill[$playerName]);
            return true;
        } elseif (isset($this->onDelChestRefill[$playerName])){
            $formatPosition = Format::formatPosition($position);
            if ($this->data->get($formatPosition)){
                $this->remove($position);
                unset($this->onDelChestRefill[$playerName]);
                $player->sendTranslateMessage('SUCCESS_DEL_CHEST_REFILL');
            } else {
                $player->sendTranslateMessage('TARGET_BLOCK_IS_NOT_CHEST_REFILL');
            }
            return true;
        }
        return false;
    }

    public function onChestRefill(): void{
        $worldManager = Server::getInstance()->getWorldManager();
        foreach (array_keys($this->data->getAll()) as $xyzWorld){
            [$x, $y, $z, $worldName] = explode(':', $xyzWorld);
            $world = $worldManager->getWorldByName($worldName);
            if (!$world) continue;
            $chestTile = $world->getTileAt($x, $y, $z);
            if (!$chestTile instanceof Chest) continue;
            $chestInventory = $chestTile->getInventory();
            $inventoryData = RandomByChance::getRandomByChance($this->config->get('inventories'));
            $chestTile->getInventory()->clearAll();
            foreach ($inventoryData['inventory'] as $slotItem){
                $chestInventory->setItem($slotItem['slot'], ItemUtils::itemDataDecode($slotItem['item'])[0]);
            }
        }
        HiroCoreMain::getInstance()->broadcastMessage('CHEST_IS_REFILL');
    }

    public function getChestRefillInterval(): int{
        return $this->config->get('interval');
    }
}