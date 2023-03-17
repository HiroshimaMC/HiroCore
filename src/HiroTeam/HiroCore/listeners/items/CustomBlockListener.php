<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\blocks\custom\base\BaseDrawer;
use HiroTeam\HiroCore\blocks\custom\XpStorage;
use HiroTeam\HiroCore\forms\drawer\OpenDrawerForm;
use HiroTeam\HiroCore\forms\xpstorage\OpenXpStorageForm;
use HiroTeam\HiroCore\listeners\PluginListener;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tile\custom\DrawerTile;
use HiroTeam\HiroCore\tile\custom\XpStorageTile;
use pocketmine\block\VanillaBlocks;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\ItemFactory;

class CustomBlockListener extends PluginListener
{
    public function onInteractDrawer(PlayerInteractEvent $event){
        /** @var HiPlayer $player */
        $player = $event->getPlayer();
        $item = $event->getItem();
        $block = $event->getBlock();
        if (!$block instanceof BaseDrawer) return;
        $event->cancel();
        if ($item->getId() !== BaseDrawer::PACKING_TAPE_ITEM_ID ) {

            $blockPosition = $block->getPosition();
            $world = $blockPosition->getWorld();
            /** @var DrawerTile $tile */
            $tile = $world->getTile($blockPosition);
            if (!$tile instanceof DrawerTile) return;
            if ($player->isSneaking()) {
                if ($item->getId() === 0) return;
                if ($tile->getItem()) {
                    $toSetQuantity = $item->getCount();
                    if ($toSetQuantity + $tile->getQuantity() > $block->getMaxQuantity()) {
                        $toSetQuantity = $block->getMaxQuantity() - $tile->getQuantity();
                    }
                    if ($toSetQuantity <= 0) {
                        $player->sendTranslateTip('DRAWER_EXCEED_QUANTITY');
                        return;
                    }
                    $item->setCount($toSetQuantity);
                }
                $result = $tile->addItem($item);
                switch ($result) {
                    case DrawerTile::NEED_MAX_DURABILITY:
                        $player->sendTranslateTip('DRAWER_NEED_MAX_DURABILITY');
                        break;
                    case DrawerTile::NOT_SAME_ITEM:
                        $player->sendTranslateTip('DRAWER_NOT_SAME_ITEM');
                        break;
                    case DrawerTile::ITEM_IS_BANNED:
                        $player->sendTranslateTip('DRAWER_ITEM_IS_BANNED');
                        break;
                    case DrawerTile::ENCHANTED_ITEM_IS_NOT_ALLOWED:
                        $player->sendTranslateTip('DRAWER_ENCHANTED_ITEM_IS_NOT_ALLOWED');
                        break;
                    case DrawerTile::SUCCESS_PUT_ON_DRAWER:
                        $player->sendTranslateTip('DRAWER_SUCCESS_ADD_ITEM', [
                            'item' => $item->getName(),
                            'add_quantity' => $item->getCount(),
                            'quantity' => $tile->getQuantity(),
                            'max_quantity' => $block->getMaxQuantity(),
                        ]);
                        $playerInventory = $player->getInventory();
                        $handItem = $playerInventory->getItemInHand();
                        $playerInventory->setItemInHand($handItem->setCount($handItem->getCount() - $item->getCount()));
                        break;
                }
            } else {
                if ($event->getAction() !== PlayerInteractEvent::RIGHT_CLICK_BLOCK) return;
                $tileItem = $tile->getItem();
                if (!$tileItem) {
                    $player->sendTranslateTip('SNEAK_TO_ADD_ITEM');
                    return;
                }
                new OpenDrawerForm($player, $tile);
            }
            return;
        }
        $playerInventory = $player->getInventory();
        $playerInventory->setItemInHand($playerInventory->getItemInHand()->setCount($playerInventory->getItemInHand()->getCount() -1));
        $blockPosition = $block->getPosition();
        $world = $blockPosition->getWorld();
        $drawerPacked = ItemFactory::getInstance()->get(array_search($block->getId(), BaseDrawer::DRAWER_PACKED));
        /** @var DrawerTile $tile */
        $tile = $world->getTile($blockPosition);
        if ($tile) {
            $drawerItem = $tile->getItem();
            if ($drawerItem) {
                $tag = $drawerPacked->getNamedTag();
                $quantity = $tile->getQuantity();
                $tag->setString('drawerItem', $drawerItem->getId() . ":" . $drawerItem->getMeta() . ":" . $quantity);
                $drawerPacked->setNamedTag($tag);
                $drawerPacked->setLore([
                    $drawerItem->getName() . ' x ' . $quantity
                ]);
            }
        }
        $world->setBlock($block->getPosition(), VanillaBlocks::AIR());
        $world->dropItem($blockPosition, $drawerPacked);
    }

    public function onInteractXpStorage(PlayerInteractEvent $event){
        $block = $event->getBlock();
        if (!$block instanceof XpStorage) return;
        if ($event->getAction() !== PlayerInteractEvent::RIGHT_CLICK_BLOCK) return;
        $blockPosition = $block->getPosition();
        $tile = $blockPosition->getWorld()->getTile($blockPosition);
        if ($tile instanceof XpStorageTile){
            new OpenXpStorageForm($event->getPlayer(), $tile);
            $event->cancel();
        }
    }
}