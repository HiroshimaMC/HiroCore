<?php

namespace HiroTeam\HiroCore\items\custom\isotope;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomAxeToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseAdvancedAxe;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\ItemIdentifier;

class IsotopeAxe extends BaseAdvancedAxe implements ItemComponents
{
    use ItemComponentsTrait;

    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 1, # behind
        'y1' => 8, # on top
        'y2' => 2, # on bottom
        'z1' => 1, # right
        'z2' => 1 # left
    ];

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(802, 0), $name, CustomAxeToolTier::ISOTOPE());
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_AXE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size, true);
        $this->addComponent(new MaxStackSizeComponent(1));

    }

}