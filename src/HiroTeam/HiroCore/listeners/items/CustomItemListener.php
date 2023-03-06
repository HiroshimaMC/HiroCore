<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\items\custom\base\utility\BaseUnclaimFinder;
use HiroTeam\HiroCore\listeners\PluginListener;
use HiroTeam\HiroCore\tasks\item\UnclaimFinderTask;
use pocketmine\event\player\PlayerItemHeldEvent;

class CustomItemListener extends PluginListener
{

    public static $onUnclaimFinderTask = [];

    public function onItemHeld(PlayerItemHeldEvent $event){
        $player = $event->getPlayer();
        $item = $event->getItem();
        if (!isset(self::$onUnclaimFinderTask[$player->getName()]) && $item instanceof BaseUnclaimFinder){
            new UnclaimFinderTask($player);
            self::$onUnclaimFinderTask[$player->getName()] = true;
        }
    }


}