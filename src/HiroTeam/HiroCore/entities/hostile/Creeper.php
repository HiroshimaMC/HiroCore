<?php

namespace HiroTeam\HiroCore\entities\hostile;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class Creeper extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(1.8, 0.6);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(20);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::CREEPER;
	}

	public function getName(): string {
		return "Creeper";
	}

	public function getXpDropAmount(): int {
		return 5;
	}

	public function getDrops(): array {
		return [
			VanillaItems::GUNPOWDER()->setCount(mt_rand(0, 2))
		];
	}
}