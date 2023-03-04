<?php

namespace HiroTeam\HiroCore\items\custom\uranium;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomPickaxeToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseHoe;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class UraniumHoe extends BaseHoe implements ItemComponents
{
    use ItemComponentsTrait;

    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 0, # behind
        'y1' => 0, # on top
        'y2' => 0, # on bottom
        'z1' => 1, # right
        'z2' => 0 # left
    ];

    protected array $allowedSeed = ['59:7', '142:7', '141:7'];

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(848, 0), $name, CustomPickaxeToolTier::URANIUM());
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_HOE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size, true);
        $this->addComponent(new MaxStackSizeComponent(1));
    }
}