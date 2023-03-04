<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\items\custom\base\tools\BaseAdvancedAxe;
use HiroTeam\HiroCore\items\custom\base\tools\BaseAdvancedShovel;
use HiroTeam\HiroCore\items\custom\base\tools\BaseHammer;
use HiroTeam\HiroCore\items\custom\base\tools\BaseHoe;
use HiroTeam\HiroCore\listeners\PluginListener;
use pocketmine\event\block\BlockBreakEvent;

class CustomToolsListener extends PluginListener
{
    public function onBreak(BlockBreakEvent $event)
    {
        $tools = $event->getItem();
        if (
            $tools instanceof BaseHammer ||
            $tools instanceof BaseAdvancedAxe ||
            $tools instanceof BaseAdvancedShovel ||
            $tools instanceof BaseHoe
        ){
            $tools->breakBlock($event);
        }
    }
}