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

//TODO: Implement cat type (https://minecraft.fandom.com/wiki/Cat)
class Cat extends Living implements Ageable {

	private bool $baby = false;

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.56, 0.48);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(10);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::CAT;
	}

	public function getName(): string {
		return "Cat";
	}

	public function isBaby(): bool {
		return $this->baby;
	}

	protected function syncNetworkData(EntityMetadataCollection $properties): void {
		parent::syncNetworkData($properties);
		$properties->setGenericFlag(EntityMetadataFlags::BABY, $this->baby);
	}

	public function getXpDropAmount(): int {
		//TODO: If is breeding, mt_rand(1, 7)
		return $this->isBaby() ? 0 : mt_rand(1, 3);
	}

	public function getDrops(): array {
		if ($this->isBaby()) return [];
		return [
			VanillaItems::STRING()->setCount(mt_rand(0, 2))
		];
	}
}