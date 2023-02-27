<?php

namespace HiroTeam\HiroCore\listeners;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\ItemUtils;
use HiroTeam\HiroCore\utils\RandomByChance;
use MihaiChirculete\WorldGuard\WorldGuard;
use pocketmine\block\BlockFactory;
use pocketmine\block\BlockLegacyIds;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\network\mcpe\protocol\types\ParticleIds;
use pocketmine\plugin\Plugin;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\world\particle\BubbleParticle;
use pocketmine\world\particle\ExplodeParticle;
use pocketmine\world\Position;
use pocketmine\world\sound\EndermanTeleportSound;

class BlockListener extends PluginListener
{
    private Config $cobbleBreakerConfig;
    private WorldGuard|Plugin $Wg;

    public function __construct()
    {
        $this->cobbleBreakerConfig = new Config(Loader::getInstance()->getDataFolder() . "cobblebreaker.yml", Config::YAML);
        if (Server::getInstance()->getPluginManager()->getPlugin("WorldGuard") !== null) {
            $this->Wg = Server::getInstance()->getPluginManager()->getPlugin("WorldGuard");
        } else {
            Server::getInstance()->getLogger()->critical("WorldGuard not found, this plugin requires WorldGuard");
        }
        parent::__construct();
    }

    /**
     * @param PlayerInteractEvent $event
     * @return void
     * @priority LOWEST
     */
    public function onInteract(PlayerInteractEvent $event){
        /** @var HiPlayer $player */
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $blockId = $block->getId();
        $item = $event->getItem();
        $idMetaItem = $item->getId() . ":" . $item->getMeta();
        $blockPosition = $block->getPosition();
        if (strval($blockId) === strval($this->cobbleBreakerConfig->get('block')) and $idMetaItem === $this->cobbleBreakerConfig->get('item')){
            $world = $player->getWorld();
            $world->addParticle($blockPosition, new BubbleParticle(), [$player]);
            $world->addSound($blockPosition, new EndermanTeleportSound(), [$player]);
            $world->addParticle($blockPosition, new ExplodeParticle(), [$player]);
            $list = $this->cobbleBreakerConfig->get('list');
            $line = RandomByChance::getRandomByChance($list);
            $player->giveItems(ItemUtils::itemDataDecode($line['item']));
            $player->getInventory()->removeItem($item->setCount(1));
            $player->sendTranslateMessage('RECEIVE_COBBLE_BREAKER_ITEM', ['description' => $line['description']]);
        }
        if ($blockId === BlockLegacyIds::CHEST){
            if(ChestRefillApi::getInstance()->onInteractChest($player, $blockPosition)){
                $event->cancel();
            }
        }
    }


    private function WorldGuardProtection(Position $position): bool{
        if(isset($this->Wg)) {
            $result = true;
            if ($this->Wg->getRegionFromPosition($position) !== ""){
                $result = false;
            }
            return $result;
        }
        return true;
    }

    /**
     * @priority HIGHEST
     * @param PlayerInteractEvent $event
     * @return void
     */
    public function blockItemFrame(PlayerInteractEvent $event):void {
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $position = $block->getPosition();
        if ($this->WorldGuardProtection($position) !== true) {
            if($block->getId() === BlockLegacyIds::ITEM_FRAME_BLOCK){
                if(!$player->hasPermission("itemframe")) {
                    $event -> cancel();
                }
            }
        }
    }
}