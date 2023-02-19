<?php

namespace HiroTeam\HiroCore\entities\passive;

use pocketmine\entity\Ageable;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;

class Cow extends Living implements Ageable {

	private bool $baby = false;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(1.3, 0.9);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(10);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::COW;
	}

	public function getName(): string {
		return "Cow";
	}

	public function isBaby(): bool {
		return $this->baby;
	}

	protected function syncNetworkData(EntityMetadataCollection $properties): void {
		parent::syncNetworkData($properties);
		$properties->setGenericFlag(EntityMetadataFlags::BABY, $this->baby);
	}

	public function getXpDropAmount(): int {
		return $this->isBaby() ? 0 : mt_rand(1, 3);
	}

	public function getDrops(): array {
		if ($this->isBaby()) return [];
		return [
			VanillaItems::LEATHER()->setCount(mt_rand(0, 2)),
			VanillaItems::RAW_CHICKEN()->setCount($this->isOnFire() ? 0 : mt_rand(1, 3)),
			VanillaItems::COOKED_CHICKEN()->setCount($this->isOnFire() ? mt_rand(1, 3) : 0),
		];
	}
}