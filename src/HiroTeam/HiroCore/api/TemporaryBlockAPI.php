<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\VanillaItems;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\utils\SingletonTrait;

class TemporaryBlockAPI
{
    use SingletonTrait;

    private Config $data;

    public function __construct()
    {
        $this->data = new Config(Loader::getInstance()->getDataFolder() . 'temporaryBlock.yml', Config::YAML);
    }


    public function setTemporaryBlock(Block $block, int $timeToExpire): void{
        $position = $block->getPosition();
        $formatPosition = Format::formatPosition($position);
        $this->data->set($formatPosition, $timeToExpire);
    }

    public function removeTemporaryBlock(Block $block): void{
        $position = $block->getPosition();
        $formatPosition = Format::formatPosition($position);
        $this->data->remove($formatPosition);
    }

    public function updateTemporaryBlocks(): void
    {
        $time = time();
        $worldManager = Server::getInstance()->getWorldManager();
        foreach ($this->data->getAll() as $formatPosition => $expirationTime){
             if ($time > $expirationTime){
                 [$x, $y, $z , $worldName] = explode(':', $formatPosition);
                 $world = $worldManager->getWorldByName($worldName);
                 if (!$world && $worldManager->loadWorld($worldName)){
                      $world = $worldManager->getWorldByName($worldName);
                 }
                 $world?->getBlockAt($x, $y, $z)->onBreak(VanillaItems::AIR());
                 $this->data->remove($formatPosition);
             }
        }
    }

    public function save(): void
    {
        $this->data->save();
    }


}