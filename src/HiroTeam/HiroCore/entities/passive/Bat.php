<?php

namespace HiroTeam\HiroCore\entities\passive;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class Bat extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.5, 0.484);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(6);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::BAT;
	}

	public function getName(): string {
		return "Bat";
	}
}