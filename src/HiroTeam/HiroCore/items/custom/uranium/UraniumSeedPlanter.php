<?php

namespace HiroTeam\HiroCore\items\custom\uranium;
use customiesdevs\customies\item\component\DurabilityComponent;
use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\items\custom\base\tiers\CustomPickaxeToolTier;
use HiroTeam\HiroCore\items\custom\base\tools\BaseSeedPlanter;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\item\ItemIdentifier;

class UraniumSeedPlanter extends BaseSeedPlanter implements ItemComponents
{
    use ItemComponentsTrait;

    protected $allowedSeed = [295, 392, 391, 458, 361, 362];
    protected $cooldown = 3;
    protected array $expension = [
        'x1' => 1, # in front
        'x2' => 0, # behind
        'y1' => 0, # on top
        'y2' => 0, # on bottom
        'z1' => 1, # right
        'z2' => 0 # left
    ];

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(852, 0), $name);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::GROUP_PICKAXE);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size);
        $this->addComponent(new MaxStackSizeComponent(1));
        $this->addComponent(new DurabilityComponent(CustomPickaxeToolTier::URANIUM()->getMaxDurability()));
    }

    public function getMaxDurability(): int
    {
        return CustomPickaxeToolTier::URANIUM()->getMaxDurability();
    }
}