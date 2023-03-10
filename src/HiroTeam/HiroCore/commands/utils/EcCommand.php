<?php

namespace HiroTeam\HiroCore\commands\utils;

use HiroTeam\HiroCore\commands\IMustIG;
use HiroTeam\HiroCore\libs\CortexPE\Commando\BaseCommand;
use HiroTeam\HiroCore\player\HiPlayer;
use pocketmine\block\inventory\EnderChestInventory;
use pocketmine\block\tile\EnderChest;
use pocketmine\block\VanillaBlocks;
use pocketmine\command\CommandSender;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\convert\RuntimeBlockMapping;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\UpdateBlockPacket;
use pocketmine\player\Player;

class EcCommand extends BaseCommand implements IMustIG
{

    public function __construct()
    {
        parent::__construct("ec", "COMMAND_DESCRIPTION_EC");
        $this->setPermission("ec.use");
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        /** @var HiPlayer $sender */
        $location = $sender->getLocation();
        $world = $sender->getWorld();
        [$x, $y, $z] = [$location->getFloorX(), $location->getFloorY(), $location->getFloorZ()];
        $vector = new Vector3($x, $y, $z);
        $this->sendEnderChestPacket($sender, $vector);
        $inPositionTile = $world->getTileAt($x, $y, $z);
        if ($inPositionTile) $world->removeTile($inPositionTile);
        $ecTile = new EnderChest($world, $vector);
        $world->addTile($ecTile);
        $ecTile->setViewerCount($ecTile->getViewerCount() + 1);
        $sender->setCurrentWindow(new EnderChestInventory($ecTile->getPosition(), $sender->getEnderInventory()));
    }

    private function sendEnderChestPacket(Player $player, Vector3 $vector): void
    {
        $blockPosition = BlockPosition::fromVector3($vector);
        $packet = UpdateBlockPacket::create(
            $blockPosition,
            RuntimeBlockMapping::getInstance()->toRuntimeId(VanillaBlocks::ENDER_CHEST()->getFullId()),
            UpdateBlockPacket::FLAG_NETWORK,
            UpdateBlockPacket::DATA_LAYER_NORMAL
        );
        $player->getNetworkSession()->sendDataPacket($packet);
    }

    protected function prepare(): void
    {
    }
}