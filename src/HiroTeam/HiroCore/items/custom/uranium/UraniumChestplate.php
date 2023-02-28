<?php

namespace HiroTeam\HiroCore\items\custom\uranium;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class UraniumChestplate extends Item implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(845, 0), $name);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_CHESTPLATE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $this->addComponent(new MaxStackSizeComponent(1));
    }
}