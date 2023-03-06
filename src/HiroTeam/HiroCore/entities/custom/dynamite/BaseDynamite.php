<?php

namespace HiroTeam\HiroCore\entities\custom\dynamite;

use HiroTeam\HiroCore\Loader;
use HiroTeam\HiroCore\world\CustomExplosion;
use pocketmine\block\Block;
use pocketmine\block\Water;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Explosive;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\math\RayTraceResult;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\scheduler\ClosureTask;
use pocketmine\timings\Timings;
use pocketmine\world\sound\IgniteSound;

abstract class BaseDynamite extends Throwable implements Explosive
{
    protected float $explosionSize = 4;

    private Entity $entityHit;

    public function __construct(Location $location, ?CompoundTag $nbt = null, ?Entity $shootingEntity = null, bool $isLaunch = false)
    {
        parent::__construct($location, $shootingEntity, $nbt);
        if (!$isLaunch) {
            $this->flagForDespawn();
        } else {
            $dynamite = $this;
            Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($dynamite) {
                if ($dynamite->isClosed()) return;
                $dynamite->explode();
            }), mt_rand(2.5, 5) * 20);
            Loader::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($dynamite) {
                $dynamite->broadcastSound(new IgniteSound());
            }), 20);

        }
    }

    public function explode(): void
    {
        $isWater = false;
        foreach ($this->getBlocksAroundWithEntityInsideActions() as $block) {
            if ($block instanceof Water) {
                $isWater = true;
            }
        }
        $explosion = new CustomExplosion($this->getPosition(), $this->explosionSize, $this, $this->getCustomDamage());
        if (!$isWater){
            $explosion->explodeA();
        }
        $explosion->explodeB();
        $this->flagForDespawn();
    }

    public function onUpdate(int $currentTick): bool
    {
        if ($this->closed) {
            return false;
        }

        $tickDiff = $currentTick - $this->lastUpdate;
        if ($tickDiff <= 0) {
            if (!$this->justCreated) {
                $this->server->getLogger()->debug("Expected tick difference of at least 1, got $tickDiff for " . get_class($this));
            }

            return true;
        }

        $this->lastUpdate = $currentTick;

        if ($this->justCreated) {
            $this->onFirstUpdate($currentTick);
        }

        if (!$this->isAlive()) {
            if ($this->onDeathUpdate($tickDiff)) {
                $this->flagForDespawn();
            }

            return true;
        }

        $this->timings->startTiming();

        if ($this->hasMovementUpdate() && !isset($this->entityHit)) {
            $this->tryChangeMovement();

            $this->motion = $this->motion->withComponents(
                abs($this->motion->x) <= self::MOTION_THRESHOLD ? 0 : null,
                abs($this->motion->y) <= self::MOTION_THRESHOLD ? 0 : null,
                abs($this->motion->z) <= self::MOTION_THRESHOLD ? 0 : null
            );

            if ($this->motion->x != 0 || $this->motion->y != 0 || $this->motion->z != 0) {
                $this->move($this->motion->x, $this->motion->y, $this->motion->z);
            }

            $this->forceMovementUpdate = false;
        } elseif (isset($this->entityHit)) {
            if ($this->entityHit->isClosed()) {
                $this->setMotion(new Vector3(0, -$this->gravity, 0));
                $this->blockHit = null;
                unset($this->entityHit);
            } else {
                $this->teleport($this->entityHit->getEyePos()->add(0, 0.3, 0));
            }
        }

        $this->updateMovement();

        Timings::$entityBaseTick->startTiming();
        $hasUpdate = $this->entityBaseTick($tickDiff);
        Timings::$entityBaseTick->stopTiming();

        $this->timings->stopTiming();

        return ($hasUpdate || $this->hasMovementUpdate());
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.25, 0.25);
    }

    protected function onHitBlock(Block $blockHit, RayTraceResult $hitResult): void
    {

    }

    protected function onHitEntity(Entity $entityHit, RayTraceResult $hitResult): void
    {
        $this->entityHit = $entityHit;
    }

    protected function checkBlockIntersections(): void
    {
        $vectors = [];
        $isWater = false;
        foreach ($this->getBlocksAroundWithEntityInsideActions() as $block) {
            if ($block instanceof Water) {
                $isWater = true;
            }

            if (!$block->onEntityInside($this)) {
                $this->blocksAround = null;
            }
            if (($v = $block->addVelocityToEntity($this)) !== null) {
                $vectors[] = $v;
            }
        }

        if ($isWater) {
            $this->setMotion(new Vector3(0,0,0));
        } else{
            $vector = Vector3::sum(...$vectors);
            if ($vector->lengthSquared() > 0) {
                $d = 0.2;
                $this->motion = $this->motion->addVector($vector->normalize()->multiply($d));
            }
        }
    }

    abstract protected function getCustomDamage(): float;
}