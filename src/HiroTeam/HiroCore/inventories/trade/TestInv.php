<?php

namespace HiroTeam\HiroCore\inventories\trade;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\libs\fakeinventories\inventories\FakeInventory;
use HiroTeam\HiroCore\libs\fakeinventories\inventories\FakeInventorySize;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\CustomInventoryItem;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;

class TestInv extends FakeInventory
{
    private const
        SENDER_SLOTS = [
        0, 1, 2,
        9, 10, 11,
        18, 19, 20,
        27, 28, 29,
        36, 37, 38,
        45, 46, 47
    ],
        TARGET_SLOTS = [
        6, 7, 8,
        15, 16, 17,
        24, 25, 26,
        33, 34, 35,
        42, 43, 44,
        51, 52, 53
    ],
        BLOCKED_SLOTS = [4, 13, 22, 31, 40, 49],
        SENDER_CHOICE_SLOTS = [3, 12, 21, 39, 48],
        TARGET_CHOICE_SLOTS = [5, 14, 23, 41, 50],
        SENDER_INTERACT_SLOT = 30,
        TARGET_INTERACT_SLOT = 32;
    private HiPlayer $sender;
    private HiPlayer $target;
    private $senderValidated = false;
    private $targetValidated = false;

    public function __construct(HiPlayer $sender, HiPlayer $target)
    {
        $this->sender = $sender;
        $this->target = $target;
        parent::__construct(TranslateAPI::getTranslation($sender->getLang(), 'TRADE_INVENTORY_TITLE', [
            'player1' => $sender->getName(),
            'player2' => $target->getName(),
        ]), 4);
    }

    public function setItems(): void
    {
        foreach ($this->getContents(true) as $slot => $index){
            $this->setItem($slot, VanillaItems::DIAMOND()->setCount($slot));
        }
    }

    private function setDefaultItem()
    {
        $blockedSlotItem = CustomInventoryItem::BLOCK_SLOT();
        $denySlotItem = CustomInventoryItem::DENY();
        $acceptSlotItem = CustomInventoryItem::ACCEPT();
        $this->setItemToSlots(self::BLOCKED_SLOTS, $blockedSlotItem);
        $this->setItemToSlots([...self::SENDER_CHOICE_SLOTS, ...self::TARGET_CHOICE_SLOTS], $denySlotItem);
        $this->setItemToSlots(
            [self::SENDER_INTERACT_SLOT, self::TARGET_INTERACT_SLOT],
            $acceptSlotItem,
            TranslateAPI::getTranslation($this->sender->getLang(), 'TRADE_INVENTORY_ACCEPT_ITEM_NAME')
        );
    }

    public function onTransaction(Player $player, Item $sourceItem, Item $targetItem, int $slot): bool
    {
        if (in_array($slot, self::SENDER_SLOTS) && $this->sender === $player) {
            $this->denyTrade();
            return false;
        } elseif (in_array($slot, self::TARGET_SLOTS) && $this->target === $player) {
            $this->denyTrade();
            return false;
        } elseif ($slot === self::SENDER_INTERACT_SLOT && $this->sender === $player) {
            if ($this->senderValidated){
                $this->denyTrade('sender');
            } else {
                $this->acceptTrade('sender');
            }
        } elseif ($slot === self::TARGET_INTERACT_SLOT && $this->target === $player) {
            if ($this->targetValidated){
                $this->denyTrade('target');
            } else {
                $this->acceptTrade('target');
            }
        }
        return true;
    }

    private function denyTrade(string $actor = '*')
    {
        switch ($actor) {
            case '*':
                if ($this->senderValidated) {
                    $this->senderValidated = false;
                    $this->setItemAfterInteraction('sender');
                }
                if ($this->targetValidated) {
                    $this->targetValidated = false;
                    $this->setItemAfterInteraction('target');
                }
                break;
            case 'sender':
                if ($this->senderValidated) {
                    $this->senderValidated = false;
                    $this->setItemAfterInteraction('sender');
                }
                break;
            case 'target':
                if ($this->targetValidated) {
                    $this->targetValidated = false;
                    $this->setItemAfterInteraction('target');
                }
                break;
        }
    }

    private function acceptTrade(string $actor = 'sender')
    {
        switch ($actor) {
            case 'sender':
                $this->senderValidated = true;
                break;
            case 'target':
                $this->targetValidated = true;
                break;
        }

        if ($this->senderValidated && $this->targetValidated){
            $senderItems = [];
            $targetItems = [];
            foreach (self::TARGET_SLOTS as $slot){
                $senderItems[] = $this->getItem($slot);
            }
            foreach (self::SENDER_SLOTS as $slot){
                $targetItems[] = $this->getItem($slot);
            }
            $this->sender->giveItems($senderItems);
            $this->target->giveItems($targetItems);
            $this->sender->sendTranslateToast('SUCCESS_ACCEPT_TRADE', ['player' => $this->target->getName()]);
            $this->target->sendTranslateToast('SUCCESS_ACCEPT_TRADE', ['player' => $this->sender->getName()]);
            return;
        }

        $this->setItemAfterInteraction($actor);
    }

    //true for cancel transaction

    private function setItemAfterInteraction(string $actor = 'sender')
    {
        $slots = [];
        $interactSlot = -1;
        $validated = false;
        switch ($actor) {
            case 'sender':
                $slots = self::SENDER_CHOICE_SLOTS;
                $interactSlot = self::SENDER_INTERACT_SLOT;
                $validated = $this->senderValidated;
                break;
            case 'target':
                $slots = self::TARGET_CHOICE_SLOTS;
                $interactSlot = self::TARGET_INTERACT_SLOT;
                $validated = $this->targetValidated;
                break;
        }
        if ($interactSlot === -1) return;
        $denySlotItem = CustomInventoryItem::DENY();
        $acceptSlotItem = CustomInventoryItem::ACCEPT();
        if ($validated) {
            $this->setItemToSlots($slots, $acceptSlotItem);
            $this->setItemToSlots([$interactSlot], $denySlotItem, TranslateAPI::getTranslation($this->sender->getLang(), 'TRADE_INVENTORY_DENY_ITEM_NAME'));
        } else {
            $this->setItemToSlots($slots, $denySlotItem);
            $this->setItemToSlots([$interactSlot], $acceptSlotItem, TranslateAPI::getTranslation($this->sender->getLang(), 'TRADE_INVENTORY_ACCEPT_ITEM_NAME'));
        }
    }
}