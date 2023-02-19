<?php

namespace HiroTeam\HiroCore\entities\hostile;

use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

//TODO: Add boss bar
class ElderGuardian extends Living {

	protected function getInitialSizeInfo(): EntitySizeInfo {
		return new EntitySizeInfo(1.9975, 1.9975);
	}

	protected function initEntity(CompoundTag $nbt): void {
		$this->setMaxHealth(80);
		parent::initEntity($nbt);
	}

	public static function getNetworkTypeId(): string {
		return EntityIds::ELDER_GUARDIAN;
	}

	public function getName(): string {
		return "Elder Guardian";
	}

	public function getXpDropAmount(): int {
		return 10;
	}

	public function getDrops(): array {
		//TODO: Implement VanillaItems::WET_SPONGE()
		//TODO: Implement VanillaItems::RAW_COD()
		//TODO: Implement VanillaItems::COOKED_COD()
		//TODO: Add 2.5% chance of getting a random fish (https://minecraft.fandom.com/wiki/Elder_Guardian#Drops)
		if (mt_rand(1, 6) === 1) return [];
		return [
			VanillaItems::PRISMARINE_SHARD()->setCount(mt_rand(0, 2)),
			VanillaItems::PRISMARINE_CRYSTALS()->setCount(mt_rand(1, 3) === 1 ? 1 : 0)
		];
	}
}