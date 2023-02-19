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

class Donkey extends Living implements Ageable  {

	private bool $baby = false;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.75, 0.6982);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(15);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::DONKEY;
	}

	public function getName(): string {
		return "Donkey";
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
		return [
			VanillaItems::LEATHER()->setCount(mt_rand(0, 2))
		];
	}
}