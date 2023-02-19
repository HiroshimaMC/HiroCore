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

class Chicken extends Living implements Ageable {

	private bool $baby = false;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.8, 0.6);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(4);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::CHICKEN;
	}

	public function getName(): string {
		return "Chicken";
	}

	public function isBaby(): bool {
		return $this->baby;
	}

	protected function syncNetworkData(EntityMetadataCollection $properties): void {
		parent::syncNetworkData($properties);
		$properties->setGenericFlag(EntityMetadataFlags::BABY, $this->baby);
	}

	public function getXpDropAmount(): int {
		return mt_rand(1, 3);
	}

	public function getDrops(): array {
		if ($this->isBaby()) return [];
		return [
			VanillaItems::FEATHER()->setCount(mt_rand(0, 2)),
			VanillaItems::RAW_CHICKEN()->setCount($this->isOnFire() ? 0 : 1),
			VanillaItems::COOKED_CHICKEN()->setCount($this->isOnFire() ? 1 : 0),
		];
	}
}