<?php

namespace HiroTeam\HiroCore\entities\hostile;

use pocketmine\entity\Ageable;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;

class Drowned extends Living implements Ageable {

	private bool $baby = false;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(1.9, 0.3);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(20);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::DROWNED;
	}

	public function getName(): string {
		return "Drowned";
	}

	public function isBaby(): bool {
		return $this->baby;
	}

	protected function syncNetworkData(EntityMetadataCollection $properties): void {
		parent::syncNetworkData($properties);
		$properties->setGenericFlag(EntityMetadataFlags::BABY, $this->baby);
	}

	public function getXpDropAmount(): int {
		return $this->isBaby() ? 12 + mt_rand(0, 3) : 5 + mt_rand(0, 3);
	}

	public function getDrops(): array {
		return [
			VanillaItems::ROTTEN_FLESH()->setCount(mt_rand(0, 2))
		];
	}
}