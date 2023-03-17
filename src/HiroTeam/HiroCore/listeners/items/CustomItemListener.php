<?php

namespace HiroTeam\HiroCore\listeners\items;

use customiesdevs\customies\block\CustomiesBlockFactory;
use HiroTeam\HiroCore\blocks\custom\base\BaseDrawer;
use HiroTeam\HiroCore\blocks\custom\GhostBlock;
use HiroTeam\HiroCore\items\custom\base\utility\BaseUnclaimFinder;
use HiroTeam\HiroCore\items\custom\HangGlider;
use HiroTeam\HiroCore\items\custom\ObsidianBreaker;
use HiroTeam\HiroCore\listeners\PluginListener;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\item\UnclaimFinderTask;
use HiroTeam\HiroCore\world\HiroWorld;
use pocketmine\block\Barrel;
use pocketmine\block\Bedrock;
use pocketmine\block\BlockFactory;
use pocketmine\block\VanillaBlocks;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerItemHeldEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\utils\Config;
use pocketmine\world\particle\HugeExplodeSeedParticle;
use pocketmine\world\sound\ExplodeSound;

class CustomItemListener extends PluginListener
{

    public static $onUnclaimFinderTask = [];

    public function onItemHeld(PlayerItemHeldEvent $event){
        $player = $event->getPlayer();
        $item = $event->getItem();
        if (!isset(self::$onUnclaimFinderTask[$player->getName()]) && $item instanceof BaseUnclaimFinder){
            new UnclaimFinderTask($player);
            self::$onUnclaimFinderTask[$player->getName()] = true;
        }
    }

    public function playerInteract(PlayerInteractEvent $event){
        if ($event->getPlayer()->getInventory()->getItemInHand()->getId() !== VanillaItems::STICK()->getId()) return;
        $config = new Config(Loader::getInstance()->getFile() . 'src\HiroTeam\HiroCore\resources\map\idmeta_to_string_block_map.json', Config::JSON);
        $face = $event->getFace();
        $location = $event->getBlock()->getPosition();
        $x = $location->getFloorX();
        $y = $location->getFloorY();
        $z = $location->getFloorZ();
        switch ($face){
            case 1:
                $y++;
                break;
            case 2:
                $z--;
                break;
            case 3:
                $z++;
                break;
            case 4:
                $x--;
                break;
            case 5:
                $x++;
                break;
            case 6:
                $y--;
                break;
        }


        $world = $event->getPlayer()->getWorld();
        $block = $event->getBlock();
        $toSetBlock = null;
        if ($block->getId() >= 2000){
            $toSetBlock = clone $block;
        } else {
            try {
                $id = $block->getId();
                $meta = $block->getMeta();
                $blockIdentifier = $config->get($id.':'.$meta);
                if (!$blockIdentifier) return;
                $toSetBlock = CustomiesBlockFactory::getInstance()->get('hiroshima:ghost_' . $blockIdentifier);
            } catch (\InvalidArgumentException $e){}
        }
        if ($toSetBlock){
            $world->setBlockAt($x, $y, $z, $toSetBlock);
        }
    }

    /**
     * @param PlayerInteractEvent $event
     * @return void
     * @priority LOWEST
     */
    public function onInteractObsiBreaker(PlayerInteractEvent $event){
        $item = $event->getItem();
        $block = $event->getBlock();
        $blockPosition = $block->getPosition();
        if (
            $item instanceof ObsidianBreaker &&
            !HiroWorld::getInstance()->isArea($blockPosition) &&
            !$block instanceof Bedrock &&
            $block->getId() !== -161 &&
            $block->getId() !== 95
        ){
            $world = $blockPosition->getWorld();
            $world->addParticle($blockPosition, new HugeExplodeSeedParticle());
            $world->addSound($blockPosition, new ExplodeSound());
            $world->getBlock($blockPosition)->onBreak(VanillaItems::AIR());
            $item->pop();
            $event->getPlayer()->getInventory()->setItemInHand($item);
            $event->cancel();
        }
    }
}