<?php

namespace HiroTeam\HiroCore\tile\custom\drawer;

use HiroTeam\HiroCore\blocks\custom\base\BaseDrawer;
use pocketmine\block\tile\Tile;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;

class DrawerTile extends Tile
{

    const
        NEED_MAX_DURABILITY = -5,
        EXCEED_QUANTITY = -4,
        NOT_SAME_ITEM = -3,
        ITEM_IS_BANNED = -2,
        ENCHANTED_ITEM_IS_NOT_ALLOWED = -1,
        DRAWER_IS_DESTROYED = 0,
        SUCCESS_PUT_ON_DRAWER = 1
    ;
    const BANNED_ITEMS = [
        -754,
        -755,
        -759,
        -760,
        -761,
        -762,
        -763,
        -764
    ];

    private string $item;
    private int $quantity;

    public function readSaveData(CompoundTag $nbt): void
    {
        $tag = $nbt->getTag('item');
        if ($tag instanceof StringTag) {
            [$id, $meta, $quantity] = explode(':', $nbt->getString('item'));
            $this->item = "$id:$meta";
            $this->quantity = $quantity;
        }
    }

    public function init(string $item){
        [$id, $meta, $quantity] = explode(':', $item);
        $this->item = "$id:$meta";
        $this->quantity = $quantity;
    }

    /**
     * @return int|null
     */
    public function getQuantity(): ?int
    {
        return $this->quantity??null;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        if (!isset($this->item) || !isset($this->quantity)) {
            $nbt->removeTag('item');
        } else {
            $nbt->setString('item', $this->item . ':' . $this->quantity);
        }
    }


    public function getItem(): ?Item{
        if (!isset($this->item)) return null;
        [$id, $meta] = explode(':', $this->item);
        return ItemFactory::getInstance()->get($id, $meta);
    }

    public function addItem(Item $item): int{
        $drawer = $this->getBlock();
        if(!$drawer instanceof BaseDrawer) return self::DRAWER_IS_DESTROYED;
        if (!empty($item->getEnchantments())) return self::ENCHANTED_ITEM_IS_NOT_ALLOWED;
        if (in_array($item->getId(), self::BANNED_ITEMS)) return self::ITEM_IS_BANNED;

        if ($item instanceof Durable && $item->getDamage() !== 0){
            return self::NEED_MAX_DURABILITY;
        }
        $quantity = $item->getCount();
        $idMeta = $item->getId() . ':' . $item->getMeta();
        if (!isset($this->item)){
            $this->item = $idMeta;
            $this->quantity = $quantity;
            return self::SUCCESS_PUT_ON_DRAWER;
        }
        if ($this->item !== $idMeta) return self::NOT_SAME_ITEM;
        $newQuantity = $quantity + $this->quantity;
        if ($newQuantity > $drawer->getMaxQuantity()) return self::EXCEED_QUANTITY;
        $this->quantity = $newQuantity;
        return self::SUCCESS_PUT_ON_DRAWER;
    }


    public function reduceItemQuantity(int $quantity): bool{
        $drawer = $this->getBlock();
        if(!$drawer instanceof BaseDrawer) return false;
        if (!isset($this->item) || !isset($this->quantity)) return false;
        $newQuantity = $this->quantity - $quantity;
        if ($newQuantity < 0) return false;
        if ($newQuantity === 0){
            unset($this->item);
            unset($this->quantity);
        } else {
            $this->quantity = $newQuantity;
        }
        return true;
    }
}