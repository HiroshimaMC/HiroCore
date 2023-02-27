<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\api\ChestRefillApi;
use HiroTeam\HiroCore\tasks\BaseDelayedTask;

class ChestRefillTask extends BaseDelayedTask
{
    public function getTick(): int
    {
        return ChestRefillApi::getInstance()->getChestRefillInterval() * 20 * 60;
    }

    public function onRun(): void
    {
        ChestRefillApi::getInstance()->onChestRefill();
    }
}