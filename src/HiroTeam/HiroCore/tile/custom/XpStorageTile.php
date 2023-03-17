<?php

namespace HiroTeam\HiroCore\tile\custom;

use HiroTeam\HiroCore\blocks\custom\XpStorage;
use pocketmine\block\tile\Tile;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;

class XpStorageTile extends Tile
{
    const
        NOT_ENOUGH_XP = -2,
        EXCEED_QUANTITY = -1,
        XP_STORAGE_IS_DESTROY = 0,
        SUCCESS = 1;

    private int $xp = 0;


    public function addXp(int $quantity): int{
        if ($quantity === 0) return -3;
        if (!$this->getBlock() instanceof XpStorage) return self::XP_STORAGE_IS_DESTROY;
        $newQuantity = $this->xp + $quantity;
        if ($newQuantity > XpStorage::MAX_XP) return self::EXCEED_QUANTITY;
        $this->xp += $quantity;
        return self::SUCCESS;
    }

    public function removeXp(int $quantity): int{
        if ($quantity === 0) return -3;
        if (!$this->getBlock() instanceof XpStorage) return self::XP_STORAGE_IS_DESTROY;
        $newQuantity = $this->xp - $quantity;
        if ($newQuantity < 0) return self::NOT_ENOUGH_XP;
        $this->xp-=$quantity;
        return self::SUCCESS;
    }



    public function readSaveData(CompoundTag $nbt): void
    {
        if ($nbt->getTag('xp') instanceof IntTag){
            $this->xp = $nbt->getInt('xp');
        }
    }

    /**
     * @return int
     */
    public function getXp(): int
    {
        return $this->xp;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setInt('xp', $this->xp);
    }
}