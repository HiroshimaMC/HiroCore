<?php

declare(strict_types=1);

namespace HiroTeam\HiroCore\libs\fakeinventories\listeners\inventory;

use HiroTeam\HiroCore\libs\fakeinventories\FakeInventoryMain;
use HiroTeam\HiroCore\libs\fakeinventories\inventories\FakeInventory;
use HiroTeam\HiroCore\libs\fakeinventories\inventories\MultiInventory;
use pocketmine\event\inventory\InventoryCloseEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\inventory\transaction\action\SlotChangeAction;

class InventoryTransactionListener implements Listener
{

    /**
     * @param InventoryTransactionEvent $e
     * @priority NORMAL
     * @ignoreCancelled true
     */

    public function onTransaction(InventoryTransactionEvent $e): void
    {
        $transaction = $e->getTransaction();
        $player = $transaction->getSource();
        $inventories = $transaction->getInventories();
        $actions = $transaction->getActions();
        $fakeInventory = FakeInventoryMain::getInstance()->getFakeInventoryManager()->getInventory($player->getName());
        foreach ($inventories as $inventory) {
            if ($inventory instanceof FakeInventory) {
                if ($fakeInventory === null) {
                    $e->cancel();
                    return;
                }
                foreach ($actions as $action) {
                    if (!$action instanceof SlotChangeAction || $action->getInventory() !== $inventory)
                        continue;
                    $fakeInventory->onTransaction($player, $action->getSourceItem(), $action->getTargetItem(), $action->getSlot()) ? $e->cancel() : $e->uncancel();
                    if ($fakeInventory instanceof MultiInventory){
                        $multiInventories = FakeInventoryMain::getInstance()->getFakeInventoryManager()->getMultiInventory($fakeInventory->getPlayers());
                        foreach ($multiInventories as $index => $multiInventory){
                            if ($index === $player->getName()) continue;
                            $multiInventory->onTransaction($player, $action->getSourceItem(), $action->getTargetItem(), $action->getSlot());
                            if (!$e->isCancelled()){
                                $multiInventory->setItem($action->getSlot(), $action->getTargetItem());
                            }
                        }
                    }
                }
            }
        }
    }

    public function onQuit(PlayerQuitEvent $event){
        FakeInventoryMain::getInstance()->getFakeInventoryManager()->removePlayerMultiInventory($event->getPlayer());
    }

    public function onQuitInventory(InventoryCloseEvent $event){
        if (($fakeInventory = $event->getInventory()) instanceof MultiInventory){
            $fakeInvManager = FakeInventoryMain::getInstance()->getFakeInventoryManager();
            $multiInventories = $fakeInvManager->getMultiInventory($fakeInventory->getPlayers());
            foreach ($multiInventories as $playerName => $multiInventory){

            }
        }
    }
}