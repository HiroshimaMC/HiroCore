<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\api\TemporaryBlockAPI;
use HiroTeam\HiroCore\tasks\async\ClearCacheAsync;
use HiroTeam\HiroCore\tasks\BaseDelayedTask;
use pocketmine\Server;

class OnHourTask extends BaseDelayedTask
{

    public function getTick(): int
    {
        return 20 * 60 * 60;
    }

    public function onRun(): void
    {
        Server::getInstance()->getAsyncPool()->submitTask(new ClearCacheAsync());
        TemporaryBlockAPI::getInstance()->updateTemporaryBlocks();
    }
}