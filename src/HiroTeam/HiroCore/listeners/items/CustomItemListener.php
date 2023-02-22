<?php

namespace HiroTeam\HiroCore\listeners\items;

use HiroTeam\HiroCore\listeners\PluginListener;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\event\player\PlayerInteractEvent;

class CustomItemListener extends PluginListener
{
    /**
     * @var array
     */
    private $sticks;

    /**
     * @var array
     */
    private $cooldown = [];

    public function __construct()
    {
        parent::__construct();
        $this->sticks = [
            '424:0' => [new EffectInstance(
                VanillaEffects::INSTANT_HEALTH(),
                1,
                3,
                false
            ), '§aTu as bien été heal'],
            '353:0' => [new EffectInstance(
                VanillaEffects::SPEED(),
                12 * 20,
                3,
                false
            ), '§aTu as bien été speed']
        ];


    }

    public function onInteract(PlayerInteractEvent $event)
    {
        $item = $event->getItem();
        $idMeta = $item->getId() .':'. $item->getMeta();
        if (isset($this->sticks[$idMeta])) {
            $player = $event->getPlayer();
            $LastPlayerTime = $this->cooldown[$player->getName()] ?? 0;
            $timeNow = time();
            if($timeNow - $LastPlayerTime >= 5){
                $player->getEffects()->add($this->sticks[$idMeta][0]);
                $this->cooldown[$player->getName()] = time();
                $player->getInventory()->removeItem($item->setCount(1));
                $player->sendPopup($this->sticks[$idMeta][1]);
            }
        }
    }
}