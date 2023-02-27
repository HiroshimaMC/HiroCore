<?php

namespace HiroTeam\HiroCore\entities\projectile;

use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\entity\projectile\SplashPotion;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\world\particle\FlameParticle;
use pocketmine\world\Position;
use pocketmine\world\sound\AnvilFallSound;

class ShurikenProjectile extends SplashPotion
{

    private const DAMAGE = 7;
    private const COMBO_KNOCKBACK = 1;
    protected $gravity = 0.03;
    protected $drag = 0.01;

    protected function onHit(ProjectileHitEvent $event): void
    {
        if ($event instanceof ProjectileHitEntityEvent) {
            $victim = $event->getEntityHit();
            if (!$victim instanceof HiPlayer) return;
            $ev = new EntityDamageByEntityEvent($this->getOwningEntity() ?? $this, $victim, 16, self::DAMAGE);
            $rand = mt_rand(0, 8);
            if ($rand === 8) {
                $position = $victim->getPosition();
                $world = $position->getWorld();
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
        }
    }
}