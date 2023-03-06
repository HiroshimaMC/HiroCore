<?php

namespace HiroTeam\HiroCore\items\custom\base\tools;

use HiroTeam\HiroCore\items\custom\base\tiers\ICustomTier;
use pocketmine\block\Block;
use pocketmine\block\BlockFactory;
use pocketmine\item\Hoe;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\Position;

abstract class BaseHoe extends Hoe
{
    use BreakExpandTrait;
    use PlaceExpandTrait;

    protected array $allowedSeed = ['59:7', '142:7', '141:7', '115:3'];

    public function __construct(ItemIdentifier $identifier, string $name, ICustomTier $tier)
    {
        Item::__construct($identifier, $name);
        $this->tier = $tier;
    }

    protected function canBreak(Block $block): bool{
        $id = $block->getId();
        $meta = $block->getMeta();
        return in_array("$id:$meta", $this->allowedSeed);
    }

    public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector): ItemUseResult
    {
        if ($this->expandPlace($player, $this,$blockClicked->getPosition(), true)) return ItemUseResult::SUCCESS();
        return ItemUseResult::FAIL();
    }

    protected function getBlockToPlace(Player $player, Position $position): ?Block
    {
        $blockId = $position->getWorld()->getBlock($position)->getId();
        if (in_array($blockId, [2,3])) return BlockFactory::getInstance()->get(60, 0);
        return null;
    }


    public function getFuelTime() : int{
        return 0;
    }

    public function getAttackPoints() : int{
        return $this->tier->getBaseAttackPoints();
    }

}