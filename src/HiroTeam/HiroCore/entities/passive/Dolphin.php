<?php

namespace HiroTeam\HiroCore\entities\passive;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class Dolphin extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.39, 0.858);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(10);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::DOLPHIN;
	}

	public function getName(): string {
		return "Dolphin";
	}

	public function getXpDropAmount(): int {
		return mt_rand(1, 3);
	}

	public function getDrops(): array {
		//TODO: Implements VanillaItems::RAW_COD()
		//TODO: Implements VanillaItems::COOKED_COD()
		return [];
	}
}