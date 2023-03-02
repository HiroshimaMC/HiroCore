<?php

namespace HiroTeam\HiroCore\items\custom\dynamite;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\entities\custom\dynamite\UraniumDynamiteEntity;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ProjectileItem;
use pocketmine\player\Player;

class UraniumDynamite extends ProjectileItem implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(863, 0), $name);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS, CreativeInventoryInfo::GROUP_FIREWORK);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $this->addComponent(new MaxStackSizeComponent(16));
    }

    public function getThrowForce(): float
    {
        return 1;
    }

    protected function createEntity(Location $location, Player $thrower): Throwable
    {
        return new UraniumDynamiteEntity(
            new Location(
                $location->getX(),
                $location->getY(),
                $location->getZ(),
                $location->getWorld(),
                $location->getYaw(),
                $location->getPitch()
            ), null, $thrower, true);
    }
}