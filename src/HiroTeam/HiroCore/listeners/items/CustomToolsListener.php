<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\items\custom\base\tools\BaseHammer;
use HiroTeam\HiroCore\listeners\PluginListener;
use pocketmine\event\block\BlockBreakEvent;

class CustomToolsListener extends PluginListener
{
    public function onBreak(BlockBreakEvent $event)
    {
        $tools = $event->getItem();
        if ($tools instanceof BaseHammer){
            $tools->breakBlock($event);
        }
    }
}