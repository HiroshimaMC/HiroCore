<?php

namespace HiroTeam\HiroCore\items\custom\radium;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomAxeToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseAxe;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class RadiumAxe extends BaseAxe implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(816, 0), $name, CustomAxeToolTier::RADIUM());
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_AXE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size, true);
        $this->addComponent(new MaxStackSizeComponent(1));
    }
}