<?php

namespace HiroTeam\HiroCore\forms\drawer;

use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\blocks\custom\base\BaseDrawer;
use HiroTeam\HiroCore\libs\forms\base\BaseCustomForm;
use HiroTeam\HiroCore\libs\forms\CustomForm;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tile\custom\drawer\DrawerTile;
use pocketmine\player\Player;

class OpenDrawerForm extends BaseCustomForm
{

    private DrawerTile $tile;

    public function __construct(Player $player, DrawerTile $tile)
    {
        $this->tile = $tile;
        $block = $this->tile->getBlock();
        if ($block instanceof BaseDrawer){
            parent::__construct($player);
        }
    }

    protected function makeUI(CustomForm $form, HiPlayer $player): void
    {
        /** @var BaseDrawer $block */
        /** @var HiPlayer $player */
        $block = $this->tile->getBlock();
        $this->setTitle(TranslateAPI::getTranslation($player->getLang(), 'DRAWER_UI_TITLE', ['name' => $block->getDrawerName()]));
        $this->addLabel(TranslateAPI::getTranslation($player->getLang(), 'DRAWER_UI_TEXT', [
            'item' => $this->tile->getItem()->getName(),
            'quantity' => $this->tile->getQuantity(),
            'max_quantity' => $block->getMaxQuantity(),
        ]));
        $this->addSlider(TranslateAPI::getTranslation($player->getLang(), 'DRAWER_UI_SLIDER'), 0, $this->tile->getQuantity());
    }

    protected function handler(HiPlayer $player, array $data): void
    {
        $quantity = $data[1] ?? 0;
        if ($quantity === 0) return;
        $item = $this->tile->getItem();
        if($this->tile->reduceItemQuantity($quantity)){
            $items = [];
            while ($quantity > 0){
                $dropItem = clone $item;
                $maxCount = $item->getMaxStackSize();
                if($maxCount > $quantity){
                    $maxCount = $quantity;
                }
                $dropItem->setCount($maxCount);
                $items[] = $dropItem;
                $quantity -= $maxCount;
            }
            $player->giveItems($items);
            $player->sendTranslateMessage('DRAWER_RECOVER_SUCCESS', [
                'item' => $item->getName(),
                'quantity' => $data[1]
            ]);
        } else {
            $player->sendTranslateMessage('DRAWER_RECOVER_QUANTITY_INVALID');
        }
    }
}