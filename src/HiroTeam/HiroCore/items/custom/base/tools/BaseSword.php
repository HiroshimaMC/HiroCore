<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\items\custom\base\tiers\ICustomTier;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\Sword;

abstract class BaseSword extends Sword
{
    public function __construct(ItemIdentifier $identifier, string $name, ICustomTier $tier)
    {
        Item::__construct($identifier, $name);
        $this->tier = $tier;
    }
    public function getFuelTime() : int{
        return 0;
    }
}