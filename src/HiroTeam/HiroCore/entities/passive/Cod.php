<?php

namespace HiroTeam\HiroCore\entities\passive;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

//TODO: Implement WaterAnimal
class Cod extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.3, 0.6);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(6);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::COD;
	}

	public function getName(): string {
		return "Cod";
	}

	public function getXpDropAmount(): int {
		return mt_rand(1, 3);
	}

	public function getDrops(): array {
		//TODO: Implements VanillaItems::RAW_COD()
		//TODO: Implements VanillaItems::COOKED_COD()

		return [
			VanillaItems::BONE()->setCount(mt_rand(1, 4) === 1 ? mt_rand(1, 2) : 0)
		];
	}
}