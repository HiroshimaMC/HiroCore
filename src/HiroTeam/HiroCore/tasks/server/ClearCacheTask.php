<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\tasks\BaseDelayedTask;
use HiroTeam\HiroCore\tasks\server\async\ClearCacheAsync;
use pocketmine\Server;

class ClearCacheTask extends BaseDelayedTask
{

    public function getTick(): int
    {
        return 20 * 60 * 60;
    }

    public function onRun(): void
    {
        Server::getInstance()->getAsyncPool()->submitTask(new ClearCacheAsync());
    }
}