<?php

namespace HiroTeam\HiroCore\tasks\server;

use HiroTeam\HiroCore\tasks\BaseDelayedTask;
use HiroTeam\HiroCore\tile\custom\XpBushTile;
use pocketmine\Server;

class OnMinuteTask extends BaseDelayedTask
{

    public function getTick(): int
    {
        return 20 * 60;
    }

    public function onRun(): void
    {
        $worldManager = Server::getInstance()->getWorldManager();
        foreach ($worldManager->getWorlds() as $world){
            foreach ($world->getLoadedChunks() as $chunk){
                foreach ($chunk->getTiles() as $tile){
                    if ($tile instanceof XpBushTile){
                        $tile->update();
                    }
                }
            }
        }
    }
}