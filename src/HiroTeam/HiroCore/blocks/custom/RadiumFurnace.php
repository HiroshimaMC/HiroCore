<?php

namespace HiroTeam\HiroCore\blocks\custom;

use customiesdevs\customies\block\permutations\Permutable;
use customiesdevs\customies\block\permutations\Permutations;
use customiesdevs\customies\block\permutations\RotatableTrait;
use HiroTeam\HiroCore\libs\muqsit\invmenu\InvMenu;
use HiroTeam\HiroCore\libs\muqsit\invmenu\type\InvMenuTypeIds;
use HiroTeam\HiroCore\utils\Format;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockIdentifierFlattened;
use pocketmine\block\Furnace;
use pocketmine\block\tile\Furnace as TileFurnace;
use pocketmine\block\tile\Spawnable;
use pocketmine\block\tile\Tile;
use pocketmine\item\Item;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\BlockTransaction;
use pocketmine\world\format\Chunk;

class RadiumFurnace extends Furnace implements Permutable
{
    use RotatableTrait;

    public function __construct(BlockIdentifier $idInfo, string $name, BlockBreakInfo $breakInfo)
    {
        Block::__construct($idInfo, $name, $breakInfo);
    }

    public function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null): bool
    {
        if ($player !== null) {
            $this->facing = $player->getHorizontalFacing();
        }
        return Block::place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
    }
    public function getId() : int{
        return Block::getId();
    }

    public function readStateFromData(int $id, int $stateMeta) : void{
        $blockProperties = Permutations::fromMeta($this, $stateMeta);
        $this->facing = $blockProperties[0] ?? Facing::NORTH;
        $this->lit = 1021 === $this->getId();
    }
    public function onInteract(Item $item, int $face, Vector3 $clickVector, ?Player $player = null): bool
    {
        if ($player instanceof Player) {
            $furnace = $this->position->getWorld()->getTile($this->position);
            if ($furnace instanceof TileFurnace && $furnace->canOpenWith($item->getCustomName())) {
                $inv = InvMenu::create(InvMenuTypeIds::TYPE_FURNACE, $furnace->getInventory());
                $inv->send($player, 'Four en radium');
                //$player->setCurrentWindow($furnace->getInventory());
            }
        }
        return true;
    }
}