<?php

namespace HiroTeam\HiroCore\entities\hostile;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class CaveSpider extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(0.5, 0.7);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(12);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::CAVE_SPIDER;
	}

	public function getName(): string {
		return "Cave Spider";
	}

	public function getXpDropAmount(): int {
		return 5;
	}

	public function getDrops(): array {
		return [
			VanillaItems::FERMENTED_SPIDER_EYE()->setCount(mt_rand(1, 3) === 1 ? 1 : 0),
			VanillaItems::STRING()->setCount(mt_rand(0, 2)),
		];
	}
}