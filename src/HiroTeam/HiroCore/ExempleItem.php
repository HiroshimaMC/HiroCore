<?php

namespace HiroTeam\HiroCore;

use customiesdevs\customies\item\component\AllowOffHandComponent;
use customiesdevs\customies\item\component\HandEquippedComponent;
use customiesdevs\customies\item\component\ItemComponent;
use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\component\RenderOffsetsComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\Pickaxe;
use pocketmine\item\ToolTier;
use pocketmine\nbt\tag\CompoundTag;

class ExempleItem extends Pickaxe implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct() {
        parent::__construct(new ItemIdentifier(1000, 0), "Exemple Item", ToolTier::DIAMOND());
        $this->setupRenderOffsets(32, 32, true);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS, CreativeInventoryInfo::GROUP_SWORD);
        $this->initComponent("example_item", $creativeInfo);
        $this->addComponent(new MaxStackSizeComponent(1));
        $this->setupRenderOffsets(48, 80, true);// if false like item
    }


}