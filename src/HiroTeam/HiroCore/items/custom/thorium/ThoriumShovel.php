<?php

namespace HiroTeam\HiroCore\items\custom\thorium;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomShovelToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseAdvancedShovel;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class ThoriumShovel extends BaseAdvancedShovel implements ItemComponents
{
    use ItemComponentsTrait;

    protected array $expension = [
        'x1' => 0, # in front
        'x2' => 0, # behind
        'y1' => 1, # on top
        'y2' => 1, # on bottom
        'z1' => 1, # right
        'z2' => 1 # left
    ];

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(866, 0), $name, CustomShovelToolTier::THORIUM());
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_SHOVEL);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size);
        $this->addComponent(new MaxStackSizeComponent(1));
    }
}