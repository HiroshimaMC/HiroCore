<?php

namespace HiroTeam\HiroCore\items\custom;

use customiesdevs\customies\item\component\MaxStackSizeComponent;
use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use HiroTeam\HiroCore\entities\custom\ShurikenEntity;
use HiroTeam\HiroCore\entities\projectile\ShurikenProjectile;
use HiroTeam\HiroCore\items\ItemManager;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\entity\Location;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class Shuriken extends Item implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = "Unknown")
    {
        parent::__construct(new ItemIdentifier(861, 0), $name);
        $creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_EQUIPMENT, CreativeInventoryInfo::CATEGORY_ALL);
        $this->initComponent($identifier = Format::itemNameToIdentifier($name), $creativeInfo);
        $size = ItemManager::getImageSizeConfig()->get($identifier);
        $this->setupRenderOffsets($size, true);
        $this->addComponent(new MaxStackSizeComponent(16));

    }

    public function getThrowForce(): float
    {
        return 1.5;
    }

    public function onClickAir(Player $player, Vector3 $directionVector): ItemUseResult
    {
        $eyesVector = $player->getEyePos();
        $playerLocation = $player->getLocation();
        $shuriken = new ShurikenEntity(new Location(
            $eyesVector->getX(),
            $eyesVector->getY(),
            $eyesVector->getZ(),
            $player->getWorld(),
            $playerLocation->getYaw(),
            $playerLocation->getPitch()
        ), null, $player, (clone $this)->setCount(1));
        $shuriken->setMotion($directionVector->multiply(1.5));
        $shuriken->spawnToAll();
        $this->pop();
        return ItemUseResult::SUCCESS();
    }
}