<?php

namespace HiroTeam\HiroCore\items\custom\isotope;

use customiesdevs\customies\item\component\DurabilityComponent;
use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomPickaxeToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseSeedPlanter;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class IsotopeSeedPlanter extends BaseSeedPlanter implements ItemComponents
{
    use ItemComponentsTrait;

    protected $cooldown = 1;
    protected array $expension = [
        'x1' => 2, # in front
        'x2' => 0, # behind
        'y1' => 0, # on top
        'y2' => 0, # on bottom
        'z1' => 2, # right
        'z2' => 2 # left
    ];

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(813, 0), $name);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_PICKAXE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size, true);
        $this->addComponent(new MaxStackSizeComponent(1));
        $this->addComponent(new DurabilityComponent(CustomPickaxeToolTier::ISOTOPE()->getMaxDurability()));
    }

    public function getMaxDurability(): int
    {
        return CustomPickaxeToolTier::ISOTOPE()->getMaxDurability();
    }
}