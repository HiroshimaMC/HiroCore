<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky;

use pocketmine\entity\Location;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\world\Position;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\LuckyLevel;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\entities\Lightning;
use HiroTeam\HiroCore\player\HiPlayer;

class LuckyPickaxeSurprise extends Surprise {

	public function __construct() {
		parent::__construct("Lucky Pickaxe", LuckyLevel::LUCKY);
	}

	public function activate(HiPlayer $player, Position $position): void {
		$pos = clone $position;
		$pos->x += 2;

		$player->getWorld()->dropItem(
			$position,
			VanillaItems::DIAMOND_PICKAXE()
				->setCustomName("§r§l§9§k||§r §l§eLucky Pickaxe §l§k§9||")
				->addEnchantment(new EnchantmentInstance(VanillaEnchantments::EFFICIENCY(), 5))
				->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5))
		);

		(new Lightning(Location::fromObject($position, $position->getWorld()), null, false))->spawnToAll();
	}
}