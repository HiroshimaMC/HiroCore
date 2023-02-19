<?php

namespace HiroTeam\HiroCore\entities;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class Lightning extends Entity {

	/** @var float */
	public float $width = 0.3;

	/** @var float */
	public float $length = 0.9;

	/** @var float */
	public float $height = 1.8;

	/** @var int */
	protected int $age = 0;

	/** @var bool */
	private bool $fire;

	public function __construct(Location $location, ?CompoundTag $nbt = null, bool $fire = true) {
		$this->fire = $fire;
		parent::__construct($location, $nbt);
	}

	public function entityBaseTick(int $tickDiff = 1): bool {
		if ($this->closed) {
			return false;
		}
		$this->age += $tickDiff;
		$hasUpdate = parent::entityBaseTick($tickDiff);

		if ($this->getWorld()->getBlock($this->location)->canBeFlowedInto()) {
			if ($this->fire) $this->getWorld()->setBlock($this->location, VanillaBlocks::FIRE());

			$sound = new PlaySoundPacket();
			$sound->soundName = "ambient.weather.thunder";
			$sound->x = $this->getPosition()->getX();
			$sound->y = $this->getPosition()->getY();
			$sound->z = $this->getPosition()->getZ();
			$sound->volume = 1;
			$sound->pitch = 1;
			$this->getWorld()->broadcastPacketToViewers($this->getPosition(), $sound);
		}
		if ($this->age > 20) {
			$this->flagForDespawn();
		}
		return $hasUpdate;
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::LIGHTNING_BOLT;
	}

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo($this->height, $this->width);
	}
}