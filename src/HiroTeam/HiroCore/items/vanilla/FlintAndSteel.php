<?php

namespace HiroTeam\HiroCore\items\vanilla;

use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\block\BlockLegacyIds;
use pocketmine\block\SoulSand;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\FlintSteel;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\sound\FlintSteelSound;
use HiroTeam\HiroCore\blocks\VanillaBlockIds;

class FlintAndSteel extends FlintSteel {

	public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector) : ItemUseResult{
		if($blockReplace->getId() === BlockLegacyIds::AIR){
			$world = $player->getWorld();
			$side = $blockReplace->getSide(Facing::DOWN);
			$world->setBlock($blockReplace->getPosition(), ($side instanceof SoulSand or $side->getId() == VanillaBlockIds::SOUL_SOIL) ? BlockFactory::getInstance()->get(VanillaBlockIds::SOUL_FIRE, 0) : VanillaBlocks::FIRE());
			$world->addSound($blockReplace->getPosition()->add(0.5, 0.5, 0.5), new FlintSteelSound());

			$this->applyDamage(1);

			return ItemUseResult::SUCCESS();
		}

		return ItemUseResult::NONE();
	}
}