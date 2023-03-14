<?php

namespace HiroTeam\HiroCore\events;

use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\block\Block;
use pocketmine\event\Event;
use pocketmine\math\Vector3;

class ContinueBlockBreakEvent extends Event
{
    public function __construct(
        private HiPlayer $player,
        private Vector3 $vector
    )
    {
    }

    public function getBlock(): Block{
        return $this->player->getWorld()->getBlock($this->vector);
    }

    /**
     * @return HiPlayer
     */
    public function getPlayer(): HiPlayer
    {
        return $this->player;
    }
}