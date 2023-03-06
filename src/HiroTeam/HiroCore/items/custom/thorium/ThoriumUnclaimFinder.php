<?php

namespace HiroTeam\HiroCore\items\custom\thorium;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomUnclaimFinderTier;
use HiroTeam\HiroCore\items\custom\base\utility\BaseUnclaimFinder;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class ThoriumUnclaimFinder extends BaseUnclaimFinder implements ItemComponents
{
    use ItemComponentsTrait;

    protected int $chunkRadius = 12;

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(842, 0), $name, CustomUnclaimFinderTier::THORIUM());
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_ANVIL);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size);
        $this->addComponent(new MaxStackSizeComponent(1));
    }
}