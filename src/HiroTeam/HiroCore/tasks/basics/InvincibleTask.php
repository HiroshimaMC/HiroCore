<?php

namespace HiroTeam\HiroCore\tasks\basics;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\scheduler\Task;

class InvincibleTask extends Task
{
    const INVINCIBLE_TIME = 5;

    public function __construct(private HiPlayer $player)
    {
        Loader::getInstance()->getScheduler()->scheduleDelayedTask($this, 20 * self::INVINCIBLE_TIME);
        $this->player->setInvincible(true);
    }

    public function onRun(): void
    {
        $this->player->setInvincible(false);
    }
}