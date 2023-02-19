<?php

namespace HiroTeam\HiroCore\blocks\luckyBlock;


use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\GlazedTerracotta;
use pocketmine\item\Item;
use pocketmine\player\Player;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\lucky\{
	DiamondBlockSurprise,
	EmeraldBlockSurprise,
	IronBlockSurprise,
	LuckyAxeSurprise,
	LuckyPickaxeSurprise,
	LuckySwordSurprise,
	XPRainSurprise
};
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral\CakeSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral\CookieSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\neutral\DyeSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\Surprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\AnvilRainSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\CobwebSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\EnclosedWaterSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\ExplosionSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\LavaTrapSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\StrategicTntSurprise;
use HiroTeam\HiroCore\blocks\luckyBlock\surprises\unlucky\TntSurprise;
use HiroTeam\HiroCore\player\HiPlayer;

class LuckyBlock extends GlazedTerracotta {

	/** @var Surprise[] */
	private array $surprises = [];

	public function __construct(BlockIdentifier $idInfo, string $name, BlockBreakInfo $breakInfo) {
		parent::__construct($idInfo, $name, $breakInfo);

		// UNLUCKY
		$this->surprises[] = new AnvilRainSurprise();
		$this->surprises[] = new CobwebSurprise();
		$this->surprises[] = new EnclosedWaterSurprise();
		$this->surprises[] = new ExplosionSurprise();
		$this->surprises[] = new LavaTrapSurprise();
		$this->surprises[] = new LavaTrapSurprise();
		$this->surprises[] = new TntSurprise();
		$this->surprises[] = new StrategicTntSurprise();

		// NEUTRAL
		$this->surprises[] = new CakeSurprise();
		$this->surprises[] = new CookieSurprise();
		$this->surprises[] = new DyeSurprise();

		// LUCKY
		$this->surprises[] = new XPRainSurprise();
		$this->surprises[] = new DiamondBlockSurprise();
		$this->surprises[] = new EmeraldBlockSurprise();
		$this->surprises[] = new IronBlockSurprise();
		$this->surprises[] = new LuckyAxeSurprise();
		$this->surprises[] = new LuckyPickaxeSurprise();
		$this->surprises[] = new LuckySwordSurprise();
	}

	public function onBreak(Item $item, ?Player $player = null): bool {
		parent::onBreak($item, $player);

		if (is_null($player)) return false;

		/** @var HiPlayer $player */
		$this->surprises[array_rand($this->surprises)]->activate($player, $this->position);
		return true;
	}

	public function getDrops(Item $item): array {
		return [];
	}
}