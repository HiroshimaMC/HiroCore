<?php
namespace HiroTeam\HiroCore\entities\utility;
use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class FloatingTextEntity extends Entity
{

    protected $gravity = 0;
    protected $gravityEnabled = false;
    private string $uniqId;

    public function __construct(Location $location, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $nbt);
        $this->setScale(0.00001);
        $this->setNameTagAlwaysVisible();
    }

    public function attack(EntityDamageEvent $source): void
    {
        if ($source instanceof EntityDamageByEntityEvent){
            $damager = $source->getDamager();
            if (!($damager instanceof HiPlayer)) return;
            $handItem = $damager->getInventory()->getItemInHand();
            if ($handItem->getId() === VanillaItems::WOODEN_AXE()->getId() && $damager->hasPermission('admin') && $handItem->hasEnchantment(CustomEnchantments::ADMIN_AXE())){
                $this->flagForDespawn();
                $damager->sendTranslateMessage('SUCCESS_DEL_ENTITY');
            }
        }
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.1, 0.1);
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::PIG;
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();
        $nbt->setString('uniqId', $this->uniqId);
        return $nbt;
    }

    /**
     * @return string
     */
    public function getUniqId(): string
    {
        return $this->uniqId;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);
        if ($nbt->getTag('uniqId') instanceof StringTag) {
            $uniqId = $nbt->getString('uniqId');
            $this->uniqId = $uniqId;
        } else {
            $this->uniqId = uniqid();
        }
    }
}