<?php

namespace HiroTeam\HiroCore\entities\custom;

use HiroTeam\HiroCore\enchantment\CustomEnchantments;
use HiroTeam\HiroCore\items\custom\Shuriken;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Arrow;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityItemPickupEvent;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\player\Player;
use pocketmine\world\particle\FlameParticle;
use pocketmine\world\Position;
use pocketmine\world\sound\AnvilFallSound;
use pocketmine\world\sound\EndermanTeleportSound;

class ShurikenEntity extends Arrow
{

    private const DAMAGE = 7;
    private const COMBO_KNOCKBACK = 1;

    private ?Shuriken $shuriken;

    protected $gravity = 0.025;

    public function __construct(Location $location, ?CompoundTag $nbt = null, ?Entity $shootingEntity = null, ?Shuriken $shuriken = null)
    {
        parent::__construct($location, $shootingEntity, false, $nbt);
        if (!$shuriken) {
            $this->flagForDespawn();
        } else {
            $this->shuriken = $shuriken;
        }
    }

    public static function getNetworkTypeId(): string
    {
        return 'hiroshima:shuriken';
    }

    public function onCollideWithPlayer(Player $player): void
    {
        if ($this->blockHit === null) {
            return;
        }

        $item = $this->shuriken;
        $playerInventory = match (true) {
            !$player->hasFiniteResources() => null, //arrows are not picked up in creative
            $player->getOffHandInventory()->getItem(0)->canStackWith($item) && $player->getOffHandInventory()->canAddItem($item) => $player->getOffHandInventory(),
            $player->getInventory()->canAddItem($item) => $player->getInventory(),
            default => null
        };

        $ev = new EntityItemPickupEvent($player, $this, $item, $playerInventory);
        if ($player->hasFiniteResources() && $playerInventory === null) {
            $ev->cancel();
        }
        if ($this->pickupMode === self::PICKUP_NONE || ($this->pickupMode === self::PICKUP_CREATIVE && !$player->isCreative())) {
            $ev->cancel();
        }

        $ev->call();
        if ($ev->isCancelled()) {
            return;
        }

        foreach ($this->getViewers() as $viewer) {
            $viewer->getNetworkSession()->onPlayerPickUpItem($player, $this);
        }

        $ev->getInventory()?->addItem($ev->getItem());
        $this->flagForDespawn();
    }

    protected function onHit(ProjectileHitEvent $event): void
    {
        if ($event instanceof ProjectileHitEntityEvent) {
            $victim = $event->getEntityHit();
            $ev = new EntityDamageByEntityEvent($this->getOwningEntity() ?? $this, $victim, 16, self::DAMAGE);
            $rand = mt_rand(0, 8);
            $position = $victim->getPosition();
            $world = $position->getWorld();
            if ($rand === 8) {
                $minX = $position->getX() - 1;
                $maxX = $position->getX() + 1;

                $minY = $position->getY() - 1;
                $maxY = $position->getY() + 1;

                $minZ = $position->getZ() - 1;
                $maxZ = $position->getZ() + 1;
                for ($x = $minX; $x <= $maxX; $x++) {
                    for ($y = $minY; $y <= $maxY; $y++) {
                        for ($z = $minZ; $z <= $maxZ; $z++) {
                            $world->addParticle(new Position($x, $y, $z, $world), new FlameParticle());
                        }
                    }
                }
                $world->addSound($position, new AnvilFallSound());
                $ev->setKnockBack(self::COMBO_KNOCKBACK);
            }
            $victim->attack($ev);
            if ($this->shuriken->hasEnchantment($enchant = CustomEnchantments::SHURIKEN_PERMUTATION()) && $owner = $this->getOwningEntity()){
                $victimPosition = $victim->getPosition();
                $ownerPosition = $owner->getPosition();
                $victim->teleport($ownerPosition);
                $owner->teleport($victimPosition);
                $world->addSound($victimPosition, new EndermanTeleportSound());
                $world->addSound($ownerPosition, new EndermanTeleportSound());
            }
        }
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.25, 0.25);
    }

    public function attack(EntityDamageEvent $source) : void{
        if ($source->getCause() === EntityDamageEvent::CAUSE_ENTITY_EXPLOSION){
            $this->flagForDespawn();
        } else {
            parent::attack($source);
        }
    }
}