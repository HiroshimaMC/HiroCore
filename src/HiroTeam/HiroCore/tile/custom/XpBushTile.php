<?php

namespace HiroTeam\HiroCore\tile\custom;

use customiesdevs\customies\block\CustomiesBlockFactory;
use HiroTeam\HiroCore\blocks\custom\xpbush\XpBush0;
use HiroTeam\HiroCore\blocks\custom\xpbush\XpBush1;
use pocketmine\block\tile\Tile;
use pocketmine\nbt\tag\CompoundTag;

class XpBushTile extends Tile
{
    private int $timeToGrownUp = 5;
    private int $berriesQuantity = 0;

    public function update(){
        if ($this->getBlock() instanceof XpBush0){
            if ($this->timeToGrownUp <= 0){
                $position = $this->getPosition();
                $position->getWorld()->setBlock($position, CustomiesBlockFactory::getInstance()->get('hiroshima:xp_bush_1'));
                $this->berriesQuantity = mt_rand(1,3);
            } else {
                $rand = mt_rand(0, 2);
                $this->timeToGrownUp -= $rand;
            }
        }
    }

    public function reset(){
        $this->timeToGrownUp = 5;
        $position = $this->getPosition();
        $position->getWorld()->setBlock($position, CustomiesBlockFactory::getInstance()->get('hiroshima:xp_bush_0'));
    }

    public function readSaveData(CompoundTag $nbt): void
    {
        if ($this->getBlock() instanceof XpBush1){
            $this->berriesQuantity = mt_rand(1,3);
        }
    }

    /**
     * @return int
     */
    public function getBerriesQuantity(): int
    {
        return $this->berriesQuantity;
    }

    public function subtractBerriesQuantity(): bool{
        if ($this->berriesQuantity === 0) return false;
        $this->berriesQuantity--;
        return true;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        // TODO: Implement writeSaveData() method.
    }
}